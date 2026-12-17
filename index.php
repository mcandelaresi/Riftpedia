<?php
// Mijael Candelaresi · PT05 · Riftpedia
// Inicia la sessió i recupera el compte si hi ha una galeta vàlida.
// Podem mostrar l'error sense connectar-nos a la base de dades.
if (($_GET["pagina"] ?? "") === "error404") {
    require __DIR__ . "/vista/error404.php";
    exit;
}

// Separem les galetes de Riftpedia de les altres pràctiques de localhost.
$ruta = rtrim(dirname($_SERVER["SCRIPT_NAME"]), "/\\") . "/";
session_name("RIFTPEDIA");
session_set_cookie_params([
    "path" => $ruta,
    "httponly" => true,
    "secure" => !empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off",
    "samesite" => "Lax"
]);
ini_set("session.use_strict_mode", "1");
ini_set("display_errors", "0");
session_start();

// Carreguem la configuració i el model de la sessió recordada
require_once __DIR__ . "/config/database.php";
require_once __DIR__ . "/model/model_recordar.php";

// Connectem amb la base de dades
$connexio = connectarBDD();

// El rol es consulta a la base de dades a cada petició.
if (!isset($_SESSION["usuari_id"])) {
    $id = comprovarTokenRecordar($connexio);
    if ($id !== false) {
        iniciarSessio($id);
    }
}

// Carreguem el controlador principal
require_once __DIR__ . "/controlador/controlador.php";
