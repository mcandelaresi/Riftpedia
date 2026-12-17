<?php
// Mijael Candelaresi · PT05 · Riftpedia
// El menú canvia segons la sessió i el rol de l’usuari.

?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= ucfirst($pagina) ?> | La guia de Riftpedia</title>
    <link rel="stylesheet" href="css/estils.css">
</head>
<body>
    <a class="salt-contingut" href="#contingut-principal">Salta al contingut principal</a>
    <header class="capcalera">
        <a class="logotip" href="index.php">
            <img src="img/logotip.webp" alt="La guia de Riftpedia – Inici">
        </a>
        <nav class="navegacio" aria-label="Navegació principal">
            <a href="index.php" <?= $pagina === "inici" ? 'aria-current="page"' : '' ?>>Inici</a>
            <a href="index.php?pagina=articles" <?= $pagina === "articles" ? 'aria-current="page"' : '' ?>>Articles</a>
        </nav>
        <?php if (isset($_SESSION["usuari_id"])): ?>
            <div class="compte">
                <a class="icona-compte" href="index.php?pagina=perfil">
                    <img src="img/perfil.svg" alt="Perfil" width="80" height="64">
                </a>
                <?php if ($usuari["rol"] === "admin"): ?>
                    <a href="index.php?pagina=admin">Administració</a>
                <?php endif; ?>
                <form action="index.php?pagina=logout" method="POST">
                    <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
                    <button class="icona-compte" type="submit">
                        <img src="img/tancar-sessio.svg" alt="Tancar sessió" width="80" height="64">
                    </button>
                </form>
            </div>
        <?php else: ?>
            <a class="boto-acces" href="index.php?pagina=login">Accés / Registre</a>
        <?php endif; ?>
    </header>
