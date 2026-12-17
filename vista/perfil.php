<?php
// Mijael Candelaresi · PT05 · Riftpedia
// Omplim els camps amb les dades actuals i mostrem l’avatar si existeix.
require __DIR__ . "/capcalera.php"; ?>
    <main class="contingut-formulari" id="contingut-principal" tabindex="-1">
        <div class="panell-imatge">
            <img src="img/arcane.webp" alt="">
        </div>
        <section class="panell-formulari" aria-labelledby="titol-formulari">
            <header>
                <p class="etiqueta">LA GUIA DE LA RIFTPEDIA</p>
                <h1 id="titol-formulari">El meu perfil</h1>
            </header>
            <?php require __DIR__ . "/errors.php"; ?>
            <form action="index.php?pagina=perfil" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
                <label for="nom_usuari">Nom d'usuari:</label>
                <input type="text" id="nom_usuari" value="<?= htmlspecialchars($usuari["nom_usuari"] ?? "", ENT_QUOTES, 'UTF-8') ?>" disabled>
                <label for="nickname">Nickname:</label>
                <input type="text" id="nickname" name="nickname" maxlength="50" value="<?= htmlspecialchars($usuari["nickname"] ?? "", ENT_QUOTES, 'UTF-8') ?>">
                <label for="correu">Correu electrònic:</label>
                <input type="email" id="correu" name="correu" maxlength="100" value="<?= htmlspecialchars($usuari["correu"] ?? "", ENT_QUOTES, 'UTF-8') ?>" required>
                <label for="avatar">Imatge de perfil:</label>
                <?php if (!empty($usuari["avatar"])): ?>
                    <img src="index.php?pagina=avatar" alt="Avatar actual" width="120">
                <?php endif; ?>
                <input type="file" id="avatar" name="avatar" accept="image/jpeg,image/png,image/webp">
                <button class="boto boto-formulari" type="submit">Guardar canvis</button>
            </form>
            <p class="enllac-formulari"><a href="index.php">Torna a la guia</a></p>
        </section>
    </main>
<?php require __DIR__ . "/peu.php"; ?>
