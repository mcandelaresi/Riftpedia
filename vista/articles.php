<?php
// Mijael Candelaresi · PT05 · Riftpedia
// En ordenar conservem el text cercat sense tornar a desar la cerca.
require __DIR__ . "/capcalera.php"; ?>
    <main class="contingut-principal" id="contingut-principal" tabindex="-1">
        <section>
            <h1>Articles</h1>
            <?php require __DIR__ . "/errors.php"; ?>
            <!-- Només el formulari de cerca desa el terme a la base de dades. -->
            <div class="filtres">
                <form action="index.php?pagina=articles&amp;ordre=<?= $ordre ?>&amp;sentit=<?= $sentit ?>" method="POST">
                    <input type="hidden" name="csrf" value="<?= $_SESSION["csrf"] ?>">
                    <label for="cerca">Cerca per títol o contingut</label>
                    <input type="search" id="cerca" name="cerca" maxlength="255" value="<?= htmlspecialchars($cerca, ENT_QUOTES, 'UTF-8') ?>">
                    <button class="boto" type="submit">Cercar</button>
                </form>
                <form action="index.php" method="GET">
                    <input type="hidden" name="pagina" value="articles">
                    <input type="hidden" name="cerca" value="<?= htmlspecialchars($cerca, ENT_QUOTES, 'UTF-8') ?>">
                    <label for="ordre">Ordena per</label>
                    <select id="ordre" name="ordre">
                        <option value="data" <?= $ordre === "data" ? "selected" : "" ?>>Data</option>
                        <option value="titol" <?= $ordre === "titol" ? "selected" : "" ?>>Títol</option>
                    </select>
                    <select name="sentit" aria-label="Sentit">
                        <option value="DESC" <?= $sentit === "DESC" ? "selected" : "" ?>>Descendent</option>
                        <option value="ASC" <?= $sentit === "ASC" ? "selected" : "" ?>>Ascendent</option>
                    </select>
                    <button class="boto boto-daurat" type="submit">Ordenar</button>
                </form>
            </div>
            <p><?= count($articles) ?> resultats · <a href="index.php?pagina=articles">Mostra tots els articles</a></p>
            <?php if (!$articles): ?>
                <p>No s’han trobat articles.</p>
            <?php endif; ?>
            <div class="llista">
                <?php foreach ($articles as $article): ?>
                    <article>
                        <h2><?= htmlspecialchars($article["titol"]) ?></h2>
                        <p><?= nl2br(htmlspecialchars($article["cos"])) ?></p>
                        <small><?= htmlspecialchars($article["autor"]) ?> · <?= date("d/m/Y", strtotime($article["data_creacio"])) ?></small>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
    </main>
<?php require __DIR__ . "/peu.php"; ?>
