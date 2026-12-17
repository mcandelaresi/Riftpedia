<?php
// Mijael Candelaresi · PT05 · Riftpedia
// Mostrem els comptes i demanem confirmació abans de suprimir-los.
require __DIR__ . "/capcalera.php"; ?>
    <main class="contingut-principal" id="contingut-principal" tabindex="-1">
        <h1>Gestió d’usuaris</h1>
        <?php require __DIR__ . "/errors.php"; ?>
        <div class="taula">
            <?php if (!empty($usuaris)): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nom d'usuari</th>
                            <th>Rol</th>
                            <th>Accions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($usuaris as $fila): ?>
                            <tr>
                                <td><?= (int)$fila["id"] ?></td>
                                <td><?= htmlspecialchars($fila["nom_usuari"], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($fila["rol"], ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <!-- Només mostrem el botó per als usuaris normals. -->
                                    <?php if ($fila["rol"] !== "admin"): ?>
                                        <form action="index.php?pagina=admin" method="POST">
                                            <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
                                            <input type="hidden" name="usuari_id" value="<?= (int)$fila["id"] ?>">
                                            <button class="boto" type="submit" onclick="return confirm('Segur que vols eliminar aquest usuari i els seus articles?');">Eliminar</button>
                                        </form>
                                    <?php else: ?>
                                        <span>Administrador</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No hi ha usuaris registrats.</p>
            <?php endif; ?>
        </div>
    </main>
<?php require __DIR__ . "/peu.php"; ?>
