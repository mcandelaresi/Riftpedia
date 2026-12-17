<?php
// Mijael Candelaresi · PT05 · Riftpedia
// Llegeix la configuració local i obre la connexió PDO.
$fitxer = __DIR__ . "/../.env";
if (!is_file($fitxer)) {
    $fitxer = __DIR__ . "/../.env.example";
}

$entorn = parse_ini_file($fitxer, false, INI_SCANNER_RAW);
if (!$entorn || !isset($entorn["DB_HOST"], $entorn["DB_NAME"], $entorn["DB_USER"], $entorn["DB_PASS"])) {
    http_response_code(500);
    exit("Revisa la configuració de la base de dades al fitxer .env.");
}

// Configuració de la base de dades
define("DB_HOST", $entorn["DB_HOST"]);
define("DB_NAME", $entorn["DB_NAME"]);
define("DB_USER", $entorn["DB_USER"]);
define("DB_PASS", $entorn["DB_PASS"]);

// Claus de reCAPTCHA del mateix fitxer .env
define("RECAPTCHA_SITE_KEY", $entorn["RECAPTCHA_SITE_KEY"] ?? "");
define("RECAPTCHA_SECRET_KEY", $entorn["RECAPTCHA_SECRET_KEY"] ?? "");

// Funció per connectar amb la base de dades
function connectarBDD()
{
    try {
        // Preparem les dades de connexió
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";

        // Creem la connexió amb PDO
        $connexio = new PDO($dsn, DB_USER, DB_PASS);

        // Configurem PDO perquè generi excepcions en cas d'error
        $connexio->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $connexio->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

        // Obtenim els resultats com a arrays associatius
        $connexio->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        // Retornem la connexió
        return $connexio;

    } catch (PDOException $error) {
        http_response_code(500);
        die("Error de connexió amb la base de dades.");
    }
}
