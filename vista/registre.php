<?php
// Mijael Candelaresi · PT05 · Riftpedia
// Demanem la contrasenya dues vegades per evitar errors d’escriptura.
require __DIR__ . "/capcalera.php"; ?>
    <main class="contingut-formulari" id="contingut-principal" tabindex="-1">
        <div class="panell-imatge">
            <img src="img/arcane.webp" alt="">
        </div>
        <section class="panell-formulari" aria-labelledby="titol-formulari">
            <header>
                <p class="etiqueta">LA GUIA DE LA RIFTPEDIA</p>
                <h1 id="titol-formulari">Crea el teu compte</h1>
            </header>
            <?php require __DIR__ . "/errors.php"; ?>
            <form action="index.php?pagina=registre" method="POST">
                <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
                <label for="nom_usuari">Nom d'usuari:</label>
                <input type="text" id="nom_usuari" name="nom_usuari" maxlength="50" value="<?= htmlspecialchars($nom_usuari, ENT_QUOTES, 'UTF-8') ?>" required>
                <label for="correu">Correu electrònic:</label>
                <input type="email" name="correu" id="correu" maxlength="100" value="<?= htmlspecialchars($correu, ENT_QUOTES, 'UTF-8') ?>" required>
                <label for="contrasenya">Contrasenya:</label>
                <input autocomplete="new-password" type="password" id="contrasenya" name="contrasenya" minlength="8" required>
                <label for="confirmar_contrasenya">Repetir contrasenya:</label>
                <input type="password" id="confirmar_contrasenya" name="confirmar_contrasenya" minlength="8" required>
                <button class="boto boto-formulari" type="submit">Crear compte</button>
            </form>
            <p class="enllac-formulari">Ja tens compte? <a href="index.php?pagina=login">Inicia la sessió</a></p>
        </section>
    </main>
<?php require __DIR__ . "/peu.php"; ?>
