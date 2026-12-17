<?php
// Mijael Candelaresi · PT05 · Riftpedia
// Consulta els articles i desa les cerques.
function obtenirArticles($connexio, $cerca, $ordre, $sentit)
{
    // Només incorporem valors coneguts a l'ORDER BY.
    $camp = $ordre === "titol" ? "a.titol" : "a.data_creacio";
    $sentit = $sentit === "ASC" ? "ASC" : "DESC";

    // Consulta per obtenir els articles i el seu autor
    $sql = "
        SELECT
            a.id,
            a.titol,
            a.cos,
            a.data_creacio,
            COALESCE(NULLIF(u.nickname, ''), u.nom_usuari) AS autor
        FROM articles a
        INNER JOIN usuaris u ON a.usuari_id = u.id
    ";

    // Si hi ha una cerca, filtrem els articles
    if ($cerca !== "") {
        $sql .= "
            WHERE a.titol LIKE :titol
            OR a.cos LIKE :cos
        ";
    }

    // Afegim l'ordenació a la consulta
    // Si dos articles tenen la mateixa data o títol, ordenem també per id.
    $sql .= " ORDER BY " . $camp . " " . $sentit . ", a.id " . $sentit;

    // Preparem la consulta
    $consulta = $connexio->prepare($sql);

    // Assignem els valors de la cerca
    if ($cerca !== "") {
        $consulta->bindValue(":titol", "%" . $cerca . "%");
        $consulta->bindValue(":cos", "%" . $cerca . "%");
    }

    // Executem la consulta
    $consulta->execute();

    // Retornem tots els articles
    return $consulta->fetchAll();
}

// Funció per guardar les cerques dels usuaris
function guardarCerca($connexio, $usuari_id, $cerca)
{
    // Preparem la consulta
    $consulta = $connexio->prepare("
        INSERT INTO cerques (usuari_id, terme)
        VALUES (:usuari_id, :terme)
    ");

    // Executem la consulta amb les dades rebudes
    $consulta->execute([
        ":usuari_id" => $usuari_id,
        ":terme" => $cerca
    ]);
}
