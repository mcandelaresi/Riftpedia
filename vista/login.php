<?php
// Mijael Candelaresi · PT05 · Riftpedia
// Després de tres errors, el formulari també demana el reCAPTCHA.
require __DIR__ . "/capcalera.php"; ?>
    <main class="contingut-formulari" id="contingut-principal" tabindex="-1">
        <div class="panell-imatge">
            <img src="img/arcane.webp" alt="">
        </div>
        <section class="panell-formulari" aria-labelledby="titol-formulari">
            <header>
                <p class="etiqueta">LA GUIA DE LA RIFTPEDIA</p>
                <h1 id="titol-formulari">Inicia la sessió</h1>
            </header>
            <?php require __DIR__ . "/errors.php"; ?>
            <form action="index.php?pagina=login" method="POST">
                <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
                <div>
                    <label for="identificador">Usuari o correu electrònic:</label>
                    <input type="text" id="identificador" name="identificador" value="<?= htmlspecialchars($identificador) ?>" required>
                </div>
                <div>
                    <label for="contrasenya">Contrasenya:</label>
                    <input autocomplete="current-password" type="password" id="contrasenya" name="contrasenya" required>
                </div>
                <div>
                    <input type="checkbox" id="recordar" name="recordar" value="1">
                    <label for="recordar">Recordar la sessió</label>
                </div>
                <?php if ($mostrar_recaptcha && (!RECAPTCHA_SITE_KEY || !RECAPTCHA_SECRET_KEY)): ?>
                    <p role="alert">Cal configurar reCAPTCHA al fitxer local .env.</p>
                <?php elseif ($mostrar_recaptcha): ?>
                    <div class="recaptcha">
                        <p>Per continuar, confirma que no ets un robot:</p>
                        <div class="g-recaptcha" data-size="compact" data-sitekey="<?= htmlspecialchars(RECAPTCHA_SITE_KEY) ?>"></div>
                        <script src="https://www.google.com/recaptcha/api.js" async defer></script>
                    </div>
                <?php endif; ?>
                <button class="boto boto-formulari" type="submit">Iniciar sessió</button>
            </form>
            <p class="enllac-formulari">Encara no tens compte? <a href="index.php?pagina=registre">Registra’t</a></p>
        </section>
    </main>
<?php require __DIR__ . "/peu.php"; ?>
