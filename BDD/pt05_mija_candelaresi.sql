-- Mijael Candelaresi · PT05 · Riftpedia
-- PT05 - Riftpedia. Importació inicial en una base de dades nova o buida.
SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS pt05_mija_candelaresi
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE pt05_mija_candelaresi;

-- =====================================================
-- TAULA USUARIS
-- =====================================================

CREATE TABLE usuaris (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom_usuari VARCHAR(50) NOT NULL UNIQUE,
    correu VARCHAR(100) NOT NULL UNIQUE,
    contrasenya VARCHAR(255) NOT NULL,

    rol ENUM('usuari', 'admin') DEFAULT 'usuari',

    nickname VARCHAR(50) DEFAULT NULL,
    avatar VARCHAR(255) DEFAULT NULL,

    remember_token_hash VARCHAR(64) DEFAULT NULL,
    remember_expiracio DATETIME DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- TAULA ARTICLES
-- =====================================================

CREATE TABLE articles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titol VARCHAR(255) NOT NULL,
    cos TEXT NOT NULL,

    data_creacio DATETIME DEFAULT CURRENT_TIMESTAMP,

    usuari_id INT NOT NULL,

    FOREIGN KEY (usuari_id)
        REFERENCES usuaris(id)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- TAULA CERQUES
-- =====================================================

CREATE TABLE cerques (
    id INT AUTO_INCREMENT PRIMARY KEY,

    usuari_id INT DEFAULT NULL,

    terme VARCHAR(255) NOT NULL,

    data_cerca DATETIME DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (usuari_id)
        REFERENCES usuaris(id)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- USUARI ADMINISTRADOR
-- =====================================================

INSERT INTO usuaris (
    nom_usuari,
    correu,
    contrasenya,
    rol,
    nickname
)
VALUES (
    'admin',
    'admin@pt05.local',
    '$2y$12$ZR97.ENDLMuMFBs/NO7Jhunxk0cAGmF1sLJzjr9UieCxwY7cV7O6q',
    'admin',
    'Administrador'
);

-- =====================================================
-- ARTICLES DE RIFTPEDIA
-- =====================================================

SET @admin_id = (
    SELECT id
    FROM usuaris
    WHERE nom_usuari = 'admin'
);

INSERT INTO articles (titol, cos, usuari_id) VALUES
    ('Campions · Tria el teu primer campió', 'Si prefereixes lluitar de prop, prova en Garen. Si vols atacar des de lluny, prova l’Ashe. Juga unes quantes partides amb el mateix campió per aprendre quan et convé avançar i quan és millor retirar-te.', @admin_id),
    ('Runes · Comença amb una pàgina recomanada', 'Durant la selecció de campió, obre el menú de runes i tria una pàgina recomanada. Llegeix la runa clau i fixa’t en què l’activa. A la partida, intenta reconèixer aquest moment.', @admin_id),
    ('Aspectes · Què canvia quan en tries un?', 'Un aspecte canvia l’aparença del campió i pot modificar les animacions i els sons. Les habilitats mantenen els mateixos efectes de joc. Si et costa reconèixer una animació, compara-la amb la de l’aspecte bàsic.', @admin_id),
    ('Objectes · La primera compra', 'Obre la botiga a la base i consulta els objectes inicials recomanats. Abans de comprar, llegeix què aporta cada opció. Si necessites resistir més a la línia, fixa’t en la vida i les opcions de recuperació.', @admin_id),
    ('Campions · Aprèn les habilitats', 'A l’eina de pràctica, llegeix la passiva i prova les habilitats Q, W i E per separat. Comprova’n l’abast i el temps de recàrrega. Quan desbloquegis la definitiva, prova com la pots combinar amb una altra habilitat.', @admin_id),
    ('Runes · Atacs seguits o intercanvis curts?', 'Algunes runes necessiten diversos atacs seguits i d’altres s’activen amb una acció puntual. Si acostumes a retirar-te després d’un sol atac, comprova si arribes a activar la runa que has escollit.', @admin_id),
    ('Aspectes · Com seleccionar un aspecte', 'Després de confirmar el campió, revisa els aspectes disponibles i selecciona’n un abans que acabi el temps. Si encara no en tens cap de desbloquejat, pots jugar amb l’aparença original.', @admin_id),
    ('Objectes · Armadura o resistència màgica?', 'Consulta el resum de la mort. Si la major part del dany rebut és físic, considera comprar armadura. Si és màgic, valora la resistència màgica. Cap de les dues redueix el dany pur.', @admin_id),
    ('Campions · Practica el darrer cop', 'En una partida de pràctica, deixa que els teus súbdits debilitin els rivals. Intenta donar el cop final a cada súbdit enemic per aconseguir or. Repeteix l’exercici durant cinc minuts i compara els resultats.', @admin_id),
    ('Objectes · Compra per components', 'Selecciona un objecte complet a la botiga i mira quins components necessita. Si encara no tens prou or, compra una de les peces. Quan tornis a la base, podràs completar l’objecte pagant la diferència.', @admin_id);
