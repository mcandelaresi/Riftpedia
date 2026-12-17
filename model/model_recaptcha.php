<?php
// Mijael Candelaresi · PT05 · Riftpedia
// Comprova la resposta de reCAPTCHA amb Google.
// Funcio per verificar el CAPTCHA amb els serveis de Google
function verificarRecaptcha(string $resposta): bool {

    // Si no hi ha cap resposta, el CAPTCHA no s'ha completat
    if ($resposta === "" || RECAPTCHA_SECRET_KEY === "" || RECAPTCHA_SITE_KEY === "") {
        return false;
    }

    // Dades que enviem a Google
    $dades = [
        "secret" => RECAPTCHA_SECRET_KEY,
        "response" => $resposta
    ];

    // Preparem la petició HTTP
    $opcions = [
        "http" => [
            "header" => "Content-type: application/x-www-form-urlencoded\r\n",
            "method" => "POST",
            "content" => http_build_query($dades),
            "timeout" => 10
        ]
    ];

    $context = stream_context_create($opcions);

    // Enviem la resposta a Google per comprovar si és valida
    // Si Google no respon, deneguem l’accés i mostrem un avís al formulari.
    $resultat = @file_get_contents("https://www.google.com/recaptcha/api/siteverify", false, $context);

    if ($resultat === false) {
        // Si hi ha hagut un error en la petició, considerem que el CAPTCHA no és vàlid
        return false;
    }

    // Convertim la resposta JSON en un array
    $verificacio = json_decode($resultat, true);

    // Retornem si Google ha validat correctament el CAPTCHA
    return isset($verificacio["success"]) && $verificacio["success"] === true;
}
