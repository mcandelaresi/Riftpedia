<?php
// Mijael Candelaresi · PT05 · Riftpedia
// Mostrem els errors del formulari sense interpretar el text com a HTML.
foreach ($errors as $error): ?>
    <p role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
<?php endforeach; ?>
