<?php
// Mijael Candelaresi · PT05 · Riftpedia
// Gestiona els comptes i els canvis del perfil.
// INICI DE SESSIÓ

// Busquem l'usuari pel nom o pel correu per comprovar la contrasenya.
function buscarUsuariLogin($connexio, $identificador)
{
    $consulta = $connexio->prepare("
        SELECT id, contrasenya
        FROM usuaris
        WHERE nom_usuari = :nom OR correu = :correu
        LIMIT 1
    ");

    $consulta->execute([
        ":nom" => $identificador,
        ":correu" => $identificador
    ]);

    return $consulta->fetch();
}

// REGISTRE

// Comprovem si el nom o el correu ja estan registrats.
function existeixUsuari($connexio, $nom_usuari, $correu)
{
    $consulta = $connexio->prepare("
        SELECT id FROM usuaris
        WHERE nom_usuari = :nom OR correu = :correu
        LIMIT 1
    ");

    $consulta->execute([
        ":nom" => $nom_usuari,
        ":correu" => $correu
    ]);

    return $consulta->fetch() !== false;
}

// El controlador ens passa el hash generat amb password_hash().
// Els comptes nous sempre tenen el rol d'usuari normal.
function registrarUsuari($connexio, $nom_usuari, $correu, $hash_contrasenya)
{
    $consulta = $connexio->prepare("
        INSERT INTO usuaris (nom_usuari, correu, contrasenya, rol)
        VALUES (:nom, :correu, :contrasenya, 'usuari')
    ");

    $consulta->execute([
        ":nom" => $nom_usuari,
        ":correu" => $correu,
        ":contrasenya" => $hash_contrasenya
    ]);
}

// PERFIL

// Obtenim les dades del compte sense carregar el hash de la contrasenya.
function obtenirUsuariPerId($connexio, $id)
{
    $consulta = $connexio->prepare("
        SELECT id, nom_usuari, nickname, correu, avatar, rol
        FROM usuaris WHERE id = :id
    ");

    $consulta->execute([":id" => $id]);
    return $consulta->fetch();
}

// Comprovem si el correu ja pertany a un altre usuari
function correuEnUs($connexio, $correu, $id)
{
    $consulta = $connexio->prepare("
        SELECT id
        FROM usuaris
        WHERE correu = :correu AND id != :id
    ");

    $consulta->execute([
        ":correu" => $correu,
        ":id" => $id
    ]);

    return $consulta->fetch() !== false;
}

// Actualitzem les dades del perfil
function actualitzarPerfil($connexio, $id, $nickname, $correu, $avatar)
{
    $consulta = $connexio->prepare("
        UPDATE usuaris
        SET nickname = :nickname,
            correu = :correu,
            avatar = :avatar
        WHERE id = :id
    ");

    $consulta->execute([
        ":nickname" => $nickname === "" ? null : $nickname,
        ":correu" => $correu,
        ":avatar" => $avatar,
        ":id" => $id
    ]);
}

// ADMINISTRACIÓ

// Obtenim tots els usuaris registrats
function obtenirUsuaris($connexio)
{
    $consulta = $connexio->query("
        SELECT id, nom_usuari, rol
        FROM usuaris
        ORDER BY id ASC
    ");

    return $consulta->fetchAll();
}

// Eliminem un usuari evitant eliminar el propi compte
function eliminarUsuari($connexio, $id_eliminar, $id_actual)
{
    $consulta = $connexio->prepare("
        DELETE FROM usuaris
        WHERE id = :id_eliminar
        AND id != :id_actual AND rol = 'usuari'
    ");

    $consulta->execute([
        ":id_eliminar" => $id_eliminar,
        ":id_actual" => $id_actual
    ]);
}

// Només acceptem imatges del formulari de perfil i generem un nom nou.
function guardarAvatar($imatge)
{
    if ($imatge["error"] !== UPLOAD_ERR_OK || $imatge["size"] > 2 * 1024 * 1024) {
        return false;
    }
    $temporal = $imatge["tmp_name"];
    $extensions = ["image/jpeg" => "jpg", "image/png" => "png", "image/webp" => "webp"];
    $tipus = mime_content_type($temporal);
    if (!isset($extensions[$tipus]) || !getimagesize($temporal)) {
        return false;
    }

    $carpeta = __DIR__ . "/../uploads/avatars/";
    if (!is_dir($carpeta) && !mkdir($carpeta, 0755, true)) {
        return false;
    }
    $nom = bin2hex(random_bytes(16)) . "." . $extensions[$tipus];
    if (move_uploaded_file($temporal, $carpeta . $nom)) {
        return "uploads/avatars/" . $nom;
    }
    return false;
}

// Limitem la lectura i l'esborrat als noms generats per l'aplicació.
function rutaAvatar($avatar)
{
    if (!preg_match('~^uploads/avatars/[a-f0-9]{32}\.(jpg|png|webp)$~D', $avatar ?? "")) {
        return false;
    }
    $ruta = __DIR__ . "/../" . $avatar;
    return is_file($ruta) && !is_link($ruta) ? $ruta : false;
}

function eliminarAvatar($avatar)
{
    $ruta = rutaAvatar($avatar);
    if ($ruta) {
        unlink($ruta);
    }
}
