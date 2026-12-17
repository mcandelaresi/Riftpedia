<?php
// Mijael Candelaresi · PT05 · Riftpedia
// Presentem les quatre seccions i oferim el registre als visitants.
require __DIR__ . "/capcalera.php"; ?>

    <main class="contingut-principal" id="contingut-principal" tabindex="-1">
        <h1>Descobreix League of Legends</h1>
        <p class="introduccio">La teva primera guia per entrar a Riftpedia.</p>
        <!-- Les quatre targetes ocupen una mateixa fila en pantalles grans. -->
        <section class="seccions" aria-label="Seccions de la guia">
            <article class="targeta" id="campions">
                <img src="img/campions.svg" alt="" class="imatge-targeta">
                <div class="text-targeta">
                    <h2>Campions</h2>
                    <p>Troba el teu estil de joc i descobreix les habilitats dels campions.</p>
                </div>
            </article>
            <article class="targeta" id="runes">
                <img src="img/runes.svg" alt="" class="imatge-targeta">
                <div class="text-targeta">
                    <h2>Runes</h2>
                    <p>Personalitza el teu campió amb runes adaptades a cada partida.</p>
                </div>
            </article>
            <article class="targeta" id="aspectes">
                <img src="img/aspectes.svg" alt="" class="imatge-targeta">
                <div class="text-targeta">
                    <h2>Aspectes</h2>
                    <p>Explora els diferents estils i aparences dels teus campions.</p>
                </div>
            </article>
            <article class="targeta" id="objectes">
                <img src="img/objectes.svg" alt="" class="imatge-targeta">
                <div class="text-targeta">
                    <h2>Objectes</h2>
                    <p>Coneix l’equipament que pots comprar durant la partida.</p>
                </div>
            </article>
        </section>
        <section class="explicacio" id="sobre-el-joc" aria-labelledby="titol-joc">
            <p class="etiqueta">EL JOC</p>
            <h2 id="titol-joc">Què és League of Legends?</h2>
            <p>League of Legends és un joc d’estratègia per equips. En el seu mapa principal, dos equips de cinc jugadors competeixen per destruir el nexe de l’equip rival.</p>
            <p>Cada jugador controla un campió amb habilitats pròpies. Durant la partida, cal col·laborar amb l’equip, aconseguir or, comprar objectes i controlar els objectius del mapa.</p>
            <p>Aquesta guia t’ajudarà a conèixer els campions, les runes, els aspectes i els objectes per començar a entendre el joc.</p>
        </section>
        <?php if (!isset($_SESSION["usuari_id"])): ?>
            <p class="accio-principal"><a class="boto boto-daurat" href="index.php?pagina=registre">Crea el teu compte</a></p>
        <?php endif; ?>
    </main>

<?php require __DIR__ . "/peu.php"; ?>
