<?php
// Mijael Candelaresi · PT05 · Riftpedia
// Valida les peticions i decideix quina vista cal carregar.
// Connexió creada a index.php
/** @var PDO $connexio */

// Carrega els models necessaris
require_once __DIR__ . "/../model/model_recaptcha.php";
require_once __DIR__ . "/../model/model_articles.php";
require_once __DIR__ . "/../model/model_usuaris.php";

// Pàgina que es vol mostrar
$pagina = $_GET["pagina"] ?? "inici";

$pagines_permeses = [
    "inici",
    "articles",
    "login",
    "registre",
    "perfil",
    "avatar",
    "admin",
    "logout"
];

if (!in_array($pagina, $pagines_permeses, true)) {
    require __DIR__ . "/../vista/error404.php";
    exit;
}

// Cada sessió té un codi per comprovar els formularis.
if (!isset($_SESSION["csrf"])) {
    $_SESSION["csrf"] = bin2hex(random_bytes(32));
}

$enviat = $_SERVER["REQUEST_METHOD"] === "POST";
if ($enviat) {
    $token = $_POST["csrf"] ?? "";
    if (!is_string($token) || !hash_equals($_SESSION["csrf"], $token)) {
        http_response_code(403);
        exit("Formulari caducat. Torna a carregar la pàgina.");
    }

    // Els camps d'aquests formularis són de text.
    foreach ($_POST as $valor) {
        if (!is_string($valor)) {
            http_response_code(400);
            exit("Dades incorrectes.");
        }
    }
}

// Comprovem si el compte encara existeix i actualitzem el rol.
if (isset($_SESSION["usuari_id"])) {
    $usuari = obtenirUsuariPerId($connexio, $_SESSION["usuari_id"]);
    if (!$usuari) {
        session_unset();
        session_destroy();
        header("Location: index.php?pagina=login");
        exit;
    }
    if ($pagina === "login" || $pagina === "registre") {
        header("Location: index.php");
        exit;
    }
}

// Variables generals
$errors = [];
$identificador = "";
$nom_usuari = "";
$correu = "";

// TANCAR SESSIÓ
if ($pagina === "logout") {
    if (!$enviat) {
        header("Location: index.php");
        exit;
    }

    // Elimina el token de Remember me
    if (isset($_SESSION["usuari_id"])) {
        eliminarTokenRecordar($connexio, (int) $_SESSION["usuari_id"]);
    }

    session_unset();
    session_destroy();

    header("Location: index.php");
    exit;
}

// PROTECCIÓ DE PÀGINES PRIVADES
if (in_array($pagina, ["perfil", "admin", "avatar"], true) && !isset($_SESSION["usuari_id"])) {
    header("Location: index.php?pagina=login");
    exit;
}

if ($pagina === "admin" && $usuari["rol"] !== "admin") {
    header("Location: index.php");
    exit;
}

// La ruta de la imatge prové del compte, mai de l'URL.
if ($pagina === "avatar") {
    $fitxer = rutaAvatar($usuari["avatar"]);
    if (!$fitxer) {
        http_response_code(404);
        exit;
    }
    header("Content-Type: " . mime_content_type($fitxer));
    header("X-Content-Type-Options: nosniff");
    header("Cache-Control: private, no-store");
    readfile($fitxer);
    exit;
}

// El comptador de sessió també compta els noms que no existeixen.
$intents = $_SESSION["intents_fallits_login"] ?? 0;
if ($pagina === "login" && $enviat) {
    $identificador = trim($_POST["identificador"] ?? "");
    $contrasenya = $_POST["contrasenya"] ?? "";

    if ($identificador === "" || $contrasenya === "") {
        $errors[] = "Has d'omplir tots els camps.";
    } elseif ($intents >= 3 && !verificarRecaptcha($_POST["g-recaptcha-response"] ?? "")) {
        $errors[] = "No s’ha pogut validar el reCAPTCHA.";
    } else {
        $compte = buscarUsuariLogin($connexio, $identificador);
        if ($compte && password_verify($contrasenya, $compte["contrasenya"])) {
            iniciarSessio($compte["id"]);
            if (($_POST["recordar"] ?? "") === "1") {
                crearTokenRecordar($connexio, $compte["id"]);
            } else {
                eliminarTokenRecordar($connexio, $compte["id"]);
            }
            header("Location: index.php");
            exit;
        }
        $_SESSION["intents_fallits_login"] = ++$intents;
        $errors[] = "L'usuari o la contrasenya no són correctes.";
    }
}
$mostrar_recaptcha = $intents >= 3;

// REGISTRAR USUARI
if ($pagina === "registre" && $enviat) {

    $nom_usuari = trim($_POST["nom_usuari"] ?? "");
    $correu = trim($_POST["correu"] ?? "");
    $contrasenya = $_POST["contrasenya"] ?? "";
    $confirmar_contrasenya = $_POST["confirmar_contrasenya"] ?? "";

    if ($nom_usuari === "" || $correu === "" || $contrasenya === "" || $confirmar_contrasenya === "") {
        $errors[] = "Has d'omplir tots els camps.";
    }

    if (str_contains($nom_usuari, "@")) {
        $errors[] = "El nom d'usuari no pot contenir @.";
    }

    if (mb_strlen($nom_usuari) > 50) {
        $errors[] = "El nom d'usuari és massa llarg.";
    }

    if (mb_strlen($correu) > 100 || !filter_var($correu, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "El correu electrònic no és vàlid.";
    }

    if (str_contains($contrasenya, "\0") || strlen($contrasenya) > 72) {
        $errors[] = "Contrasenya no vàlida. Màxim 72 bytes.";
    } elseif (mb_strlen($contrasenya) < 8) {
        $errors[] = "La contrasenya ha de tenir almenys 8 caràcters.";
    }

    if ($contrasenya !== $confirmar_contrasenya) {
        $errors[] = "Les contrasenyes no coincideixen.";
    }

    if (empty($errors)) {

        if (existeixUsuari($connexio, $nom_usuari, $correu)) {
            $errors[] = "Aquest usuari o correu ja existeix.";
        }
    }

    if (empty($errors)) {

        $contrasenya_hash = password_hash($contrasenya, PASSWORD_DEFAULT);

        registrarUsuari($connexio, $nom_usuari, $correu, $contrasenya_hash);

        header("Location: index.php?pagina=login");
        exit;
    }
}

// MODIFICAR PERFIL PERSONAL
if ($pagina === "perfil" && $enviat) {
    $nickname = trim($_POST["nickname"] ?? "");
    $correu = trim($_POST["correu"] ?? "");
    if (mb_strlen($correu) > 100 || !filter_var($correu, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "El correu electrònic no és vàlid.";
    } elseif (correuEnUs($connexio, $correu, $usuari["id"])) {
        $errors[] = "Aquest correu ja està utilitzat.";
    }
    if (mb_strlen($nickname) > 50) {
        $errors[] = "El nickname és massa llarg.";
    }

    $avatar = $usuari["avatar"];
    if (!$errors && isset($_FILES["avatar"]) && $_FILES["avatar"]["error"] !== UPLOAD_ERR_NO_FILE) {
        $avatar = guardarAvatar($_FILES["avatar"]);
        if (!$avatar) {
            $errors[] = "No s'ha pogut desar la imatge. Tria un JPG, PNG o WebP de fins a 2 MB.";
        }
    }

    if (!$errors) {
        actualitzarPerfil($connexio, $usuari["id"], $nickname, $correu, $avatar);
        if ($avatar !== $usuari["avatar"]) {
            eliminarAvatar($usuari["avatar"]);
        }
        header("Location: index.php?pagina=perfil");
        exit;
    }
    $usuari["nickname"] = $nickname;
    $usuari["correu"] = $correu;
}

// GESTIÓ D'USUARIS - ADMINISTRADOR
if ($pagina === "admin") {

    // Elimina un usuari
    if ($enviat) {
        $id = filter_var($_POST["usuari_id"] ?? "", FILTER_VALIDATE_INT);
        $compte = $id ? obtenirUsuariPerId($connexio, $id) : false;

        if (!$compte || $compte["rol"] !== "usuari") {
            $errors[] = "Només es poden eliminar comptes d'usuaris normals.";
        } else {
            eliminarUsuari($connexio, $id, $usuari["id"]);
            eliminarAvatar($compte["avatar"]);
            header("Location: index.php?pagina=admin");
            exit;
        }
    }

    // Obté tots els usuaris
    $usuaris = obtenirUsuaris($connexio);
}

// MOSTRAR ARTICLES
if ($pagina === "articles") {

    // Mantenim l'ordre escollit quan fem una cerca.
    $ordre = ($_GET["ordre"] ?? "") === "titol" ? "titol" : "data";
    $sentit = ($_GET["sentit"] ?? "") === "ASC" ? "ASC" : "DESC";
    $text = $enviat ? ($_POST["cerca"] ?? "") : ($_GET["cerca"] ?? "");
    $cerca = is_string($text) ? trim($text) : "";

    if (mb_strlen($cerca) > 255) {
        $errors[] = "La cerca no pot superar els 255 caràcters.";
        $cerca = "";
    } elseif ($enviat) {
        if ($cerca !== "") {
            guardarCerca($connexio, $_SESSION["usuari_id"] ?? null, $cerca);
        }
        // Després del POST, recarregar la pàgina no repeteix la cerca.
        $filtres = ["pagina" => "articles", "cerca" => $cerca, "ordre" => $ordre, "sentit" => $sentit];
        header("Location: index.php?" . http_build_query($filtres));
        exit;
    }

    $articles = obtenirArticles($connexio, $cerca, $ordre, $sentit);
}

// La pàgina ja s'ha comprovat amb la llista de pàgines permeses.
require __DIR__ . "/../vista/" . $pagina . ".php";
