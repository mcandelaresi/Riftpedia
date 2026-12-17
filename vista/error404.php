<?php
// Mijael Candelaresi · PT05 · Riftpedia
// Retornem el codi 404 i oferim un enllaç per tornar a l’inici.
http_response_code(404);

// Calculem la carpeta del projecte encara que la ruta incorrecta tingui subcarpetes.
$base = htmlspecialchars(rtrim(dirname($_SERVER["SCRIPT_NAME"]), "/\\"), ENT_QUOTES, "UTF-8");
?>
<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Error 404 - Pàgina no trobada</title>

    <link rel="stylesheet" href="<?= $base ?>/css/estils.css">
</head>

<body>

    <main class="error404">

        <!-- Imatge personalitzada de l'error 404 -->
        <img src="<?= $base ?>/img/error404.webp" alt="Error 404. Pàgina no trobada. La pàgina que estàs buscant no existeix o ha estat eliminada.">

        <!-- Enllaç per tornar a la pàgina principal -->
        <a href="<?= $base ?>/">Tornar a l'inici</a>

    </main>

</body>

</html>
