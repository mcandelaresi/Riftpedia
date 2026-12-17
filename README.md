# PT05 · Riftpedia

**Mijael Candelaresi · 2n DAW · M0613 · PrjF2 – Miscel·lània**

Riftpedia és una guia de League of Legends per a principiants. He separat la portada dels articles perquè el visitant pugui llegir la introducció i consultar les guies quan vulgui. Es pot cercar i ordenar sense tenir un compte.

## Instal·lació amb XAMPP

1. Descomprimeix la carpeta `PT05` dins de `C:\xampp\htdocs`. També pot estar dins d'una subcarpeta.
2. Inicia Apache i MySQL. Cal PHP 8 o superior amb PDO MySQL, mbstring, fileinfo i OpenSSL. Apache ha de permetre l'ús de `.htaccess` i tenir activat `mod_rewrite`.
3. Obre [phpMyAdmin](http://localhost/phpmyadmin/) i importa **una sola vegada** [el fitxer SQL](BDD/pt05_mija_candelaresi.sql). Crea la base de dades `pt05_mija_candelaresi`, les tres taules, l'administrador i deu articles. Cal una base nova o buida. Si ja hi tens dades, fes-ne una còpia abans de canviar res.
4. Copia `.env.example` a `.env` a l'arrel del projecte. Si falta `.env`, es llegeixen els valors locals de l'exemple (localhost, root i contrasenya buida). Si el teu MySQL té contrasenya, modifica `DB_PASS` a `.env`.
5. Per provar el CAPTCHA, configura a `.env` les claus de **reCAPTCHA v2 de casella** per a `localhost`. Escriu la clau pública a `RECAPTCHA_SITE_KEY` i la privada a `RECAPTCHA_SECRET_KEY`. Cal connexió a Internet i `allow_url_fopen` activat. Sense claus, a partir del tercer error la sessió queda pendent de validació.
6. Obre [Riftpedia](http://localhost/PT05/). Si has canviat la carpeta, adapta l'adreça. PHP ha de poder escriure a `uploads/avatars/` o crear aquesta carpeta.

Si actualitzes una instal·lació anterior, pots conservar la base de dades. El camp antic `intents_fallits` ja no es consulta. Torna a iniciar sessió perquè han canviat els noms de les galetes.

## Compte d'administració local

| Camp | Valor |
| --- | --- |
| Usuari | `admin` |
| Correu | `admin@pt05.local` |
| Contrasenya inicial | `Admin2026` |

Aquest compte és de demostració per a la pràctica. Les credencials corresponen a la importació inicial.

## Organització del codi

He fet servir MVC per separar les consultes SQL de l'HTML. `index.php` inicia la sessió i recupera el compte si hi ha un token vàlid. `controlador/controlador.php` rep els formularis, valida les dades i selecciona la vista. Les funcions de `model/` consulten la base de dades i verifiquen el CAPTCHA. Les vistes de `vista/` comparteixen la capçalera i el peu per evitar repetir el menú.

## Funcionalitats i decisions

- **Ordenació.** Es pot ordenar per data o títol en sentit ascendent o descendent. Si dos articles tenen la mateixa data, faig servir l'identificador per desempatar.
- **Cerca.** Busco el text al títol i al cos. Deso la cerca en enviar el formulari per POST i redirigeixo als resultats per GET. Així, recarregar o ordenar no duplica el registre. Si el visitant no ha iniciat sessió, el camp `usuari_id` queda a NULL.
- **Recordar la sessió.** Si l'usuari marca la casella, genero un token aleatori amb una validesa de 30 dies. La galeta conté l'identificador i el token. A la base de dades només deso el resum SHA-256 del token i la caducitat. En tancar la sessió, els anul·lo.
- **reCAPTCHA.** Després de tres intents fallits d'accés en la mateixa sessió, demano la casella i comprovo la resposta a Google des de PHP. En entrar correctament, reinicio el comptador. El registre no demana CAPTCHA. Els noms d'usuari nous no admeten @ per distingir-los dels correus.
- **Perfil.** Mostro el sobrenom, el correu i l'avatar actuals perquè l'usuari pugui editar-los. El nom d'accés és fix. Si no puja una imatge nova, conserva l'anterior.
- **Administració.** Només un administrador pot eliminar comptes d'usuaris normals. Abans d'esborrar, el formulari avisa que també es perdran els articles.

## Base de dades

[Esquema en PDF](BDD/esquema_BD.pdf)

He relacionat `usuaris` amb `articles` i `cerques`. Cada article ha de tenir un autor. He triat `ON DELETE CASCADE` perquè en eliminar un compte també s'esborrin les seves publicacions i no quedin articles sense autor o atribuïts a una altra persona. Aquesta decisió implica perdre el contingut de l'usuari eliminat.

A les cerques he triat `ON DELETE SET NULL` perquè em continua interessant saber quins temes es consulten. Es conserva el terme i la data, però s'elimina la vinculació amb el compte.

## Seguretat

- Faig servir consultes preparades amb PDO. Els camps i sentits d'ordenació es limiten als valors permesos.
- Deso les contrasenyes amb `password_hash()` i les comprovo amb `password_verify()`. Escapo el text que mostro a l'HTML amb `htmlspecialchars()`.
- Regenero l'identificador de sessió en iniciar sessió. Comprovo el rol al servidor i valido un token CSRF als formularis POST. Les galetes es limiten a la carpeta del projecte. La galeta de record utilitza HttpOnly, SameSite=Lax i Secure si hi ha HTTPS.
- Limito els avatars a 2 MB, comprovo el tipus MIME (JPEG, PNG o WebP) i genero un nom aleatori.
- A `.htaccess` desactivo el llistat de directoris i MultiViews, estableixo `index.php` com a entrada i bloquejo la IP d'exemple `192.168.1.100`. Si l'equip de proves té aquesta IP, cal adaptar la regla.
- Protegeixo els fitxers de configuració, les còpies comprimides, el README i les carpetes internes. Bloquejo l’accés directe a uploads. Només el propietari pot consultar el seu avatar mitjançant PHP. En canviar la imatge o eliminar el compte, se suprimeix el fitxer anterior. Les rutes inexistents mostren una vista pròpia amb estat HTTP 404. Els accessos prohibits retornen 403.
- Excloc de Git el fitxer privat `.env` i els avatars dels usuaris. El ZIP de lliurament exclou la carpeta .git. Cal mantenir el repositori de treball amb el seu historial.

## Comprovacions manuals

1. A Articles, cerca «Runes», canvia l'ordre i recarrega. Comprova que a `cerques` només s'ha afegit una fila.
2. Registra un usuari de prova, falla tres vegades l'accés, completa el CAPTCHA i entra amb la contrasenya correcta.
3. Marca «Recordar la sessió». Elimina només la galeta de sessió `RIFTPEDIA` i recarrega. Comprova que recuperes el compte. Tanca la sessió i verifica que ja no el recuperes.
4. Canvia el sobrenom, el correu i la imatge. Torna al perfil i comprova els valors. Prova també una imatge de més de 2 MB.
5. Intenta accedir a `index.php?pagina=admin` amb l'usuari normal. Després entra com a administrador i elimina només el compte de prova.
6. Obre una ruta inventada com `carpeta/prova` i torna a l'inici des de la pàgina 404. Comprova que l'accés directe a `.env` està prohibit.
