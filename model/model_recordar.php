<?php
// Mijael Candelaresi · PT05 · Riftpedia
// Crea, comprova i anul·la els tokens de sessió.
function iniciarSessio($id)
{
    session_regenerate_id(true);
    $_SESSION = ["usuari_id" => $id];
}

// Apliquem les mateixes opcions a la galeta de sessió i a la de record.
function galetaRecordar($valor, $caducitat)
{
    $opcions = session_get_cookie_params();
    unset($opcions["lifetime"]);
    $opcions["expires"] = $caducitat;
    setcookie("riftpedia_recordar", $valor, $opcions);
}

// La base de dades només conserva el resum del token durant 30 dies.
function crearTokenRecordar($connexio, $usuari_id)
{
    // Genera un token aleatori
    $token = bin2hex(random_bytes(32));

    // Calcula la data de caducitat
    $caducitat = time() + 30 * 86400;
    $expiracio = date("Y-m-d H:i:s", $caducitat);

    // Guarda el hash del token, mai el token original
    $token_hash = hash("sha256", $token);

    $consulta = $connexio->prepare("
        UPDATE usuaris
        SET remember_token_hash = :token_hash,
            remember_expiracio = :expiracio
        WHERE id = :id
    ");

    $consulta->execute([
        ":token_hash" => $token_hash,
        ":expiracio" => $expiracio,
        ":id" => $usuari_id
    ]);

    galetaRecordar($usuari_id . ":" . $token, $caducitat);
}

function eliminarTokenRecordar($connexio, $usuari_id)
{
    $consulta = $connexio->prepare("
        UPDATE usuaris
        SET remember_token_hash = NULL,
            remember_expiracio = NULL
        WHERE id = :id
    ");

    $consulta->execute([
        ":id" => $usuari_id
    ]);

    galetaRecordar("", time() - 3600);
}

// Retornem únicament l'identificador quan el token és vàlid.
function comprovarTokenRecordar($connexio)
{
    if (!is_string($_COOKIE["riftpedia_recordar"] ?? null)) {
        return false;
    }

    $parts = explode(":", $_COOKIE["riftpedia_recordar"], 2);

    if (count($parts) !== 2) {
        return false;
    }

    $usuari_id = filter_var($parts[0], FILTER_VALIDATE_INT);
    $token = $parts[1];

    if (!$usuari_id || !preg_match('/^[a-f0-9]{64}$/', $token)) {
        return false;
    }

    $consulta = $connexio->prepare("
        SELECT remember_token_hash, remember_expiracio
        FROM usuaris
        WHERE id = :id
    ");

    $consulta->execute([
        ":id" => $usuari_id
    ]);

    $usuari = $consulta->fetch();

    if (!$usuari) {
        return false;
    }

    // Comprova el hash del token
    if (empty($usuari["remember_token_hash"]) || !hash_equals($usuari["remember_token_hash"], hash("sha256", $token))) {
        return false;
    }

    // Comprova la caducitat
    if (empty($usuari["remember_expiracio"]) || strtotime($usuari["remember_expiracio"]) < time()) {

        eliminarTokenRecordar($connexio, $usuari_id);
        return false;
    }

    return $usuari_id;
}
