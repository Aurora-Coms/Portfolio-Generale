-- =============================================================================
--  Portfolio d'Alexandre Derbez — Base de données
-- =============================================================================
--  Compatible MySQL 8+ et MariaDB 10.4+ (Hostinger).
--
--  IMPORT (phpMyAdmin de Hostinger) :
--    1. Sélectionnez votre base dans la colonne de gauche (elle est créée
--       depuis hPanel > Bases de données > MySQL).
--    2. Onglet « Importer » > choisissez ce fichier > « Importer ».
--
--  ⚠ ATTENTION : ce script SUPPRIME puis recrée les tables. Ne le ré-importez
--    pas sur un site en production : vous perdriez vos projets et messages.
--
--  ⚠ Ce fichier ne doit PAS être envoyé dans public_html.
--
--  Aucun compte administrateur n'est créé ici : utilisez le script
--  public_html/setup-admin.php (voir README.md), puis supprimez-le.
-- =============================================================================

SET NAMES utf8mb4;
SET time_zone = '+00:00';
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS project_tags;
DROP TABLE IF EXISTS project_categories;
DROP TABLE IF EXISTS project_images;
DROP TABLE IF EXISTS projects;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS tags;
DROP TABLE IF EXISTS timeline_entries;
DROP TABLE IF EXISTS skills;
DROP TABLE IF EXISTS skill_categories;
DROP TABLE IF EXISTS skill_themes;
DROP TABLE IF EXISTS interests;
DROP TABLE IF EXISTS messages;
DROP TABLE IF EXISTS settings;
DROP TABLE IF EXISTS throttle;
DROP TABLE IF EXISTS admin_recovery_codes;
DROP TABLE IF EXISTS admins;

SET FOREIGN_KEY_CHECKS = 1;

-- -----------------------------------------------------------------------------
--  Administration
-- -----------------------------------------------------------------------------

-- Compte administrateur (un seul compte prévu, mais la table reste générique).
CREATE TABLE admins (
    id               INT UNSIGNED     NOT NULL AUTO_INCREMENT,
    username         VARCHAR(50)      NOT NULL,
    password_hash    VARCHAR(255)     NOT NULL COMMENT 'password_hash() : Argon2id ou bcrypt',
    totp_secret_enc  VARCHAR(255)     NULL     COMMENT 'Secret TOTP chiffré (AES-256-GCM avec app_key)',
    totp_enabled     TINYINT(1)       NOT NULL DEFAULT 0,
    totp_last_step   BIGINT UNSIGNED  NULL     COMMENT 'Dernier pas TOTP accepté (anti-rejeu)',
    session_version  INT UNSIGNED     NOT NULL DEFAULT 1 COMMENT 'Incrémentée pour déconnecter les autres sessions',
    last_login_at    DATETIME         NULL,
    created_at       DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at       DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_admins_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Codes de secours de la double authentification (stockés hachés).
CREATE TABLE admin_recovery_codes (
    id          INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    admin_id    INT UNSIGNED  NOT NULL,
    code_hash   VARCHAR(255)  NOT NULL,
    used_at     DATETIME      NULL,
    created_at  DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_recovery_admin (admin_id),
    CONSTRAINT fk_recovery_admin FOREIGN KEY (admin_id) REFERENCES admins (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Journal des tentatives (connexion, contact…) pour limiter le brute-force et
-- le spam. L'IP n'est jamais stockée en clair : seulement un HMAC-SHA256.
CREATE TABLE throttle (
    id          BIGINT UNSIGNED  NOT NULL AUTO_INCREMENT,
    action      VARCHAR(30)      NOT NULL,
    key_hash    CHAR(64)         NOT NULL,
    created_at  DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_throttle_lookup (action, key_hash, created_at),
    KEY idx_throttle_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Réglages clé/valeur (textes de l'accueil, liens, bandeau de stage…).
CREATE TABLE settings (
    setting_key    VARCHAR(64)  NOT NULL,
    setting_value  TEXT         NOT NULL,
    updated_at     DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (setting_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
--  Projets
-- -----------------------------------------------------------------------------

-- Catégories de projets. « section » sépare les jeux des projets techniques.
CREATE TABLE categories (
    id           INT UNSIGNED       NOT NULL AUTO_INCREMENT,
    section      ENUM('game','tech') NOT NULL,
    name         VARCHAR(80)        NOT NULL,
    slug         VARCHAR(90)        NOT NULL,
    description  VARCHAR(255)       NULL,
    position     SMALLINT UNSIGNED  NOT NULL DEFAULT 0,
    created_at   DATETIME           NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at   DATETIME           NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_categories_section_slug (section, slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Technologies / tags (Lua, Cisco, Linux…), partagés entre toutes les sections.
CREATE TABLE tags (
    id          INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    name        VARCHAR(50)   NOT NULL,
    slug        VARCHAR(60)   NOT NULL,
    created_at  DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_tags_name (name),
    UNIQUE KEY uq_tags_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Projets (jeux et projets techniques).
-- Les champs context / work_done / learnings acceptent un Markdown restreint
-- (gras, italique, listes, liens, code), toujours échappé avant affichage.
CREATE TABLE projects (
    id              INT UNSIGNED                 NOT NULL AUTO_INCREMENT,
    section         ENUM('game','tech')          NOT NULL,
    title           VARCHAR(120)                 NOT NULL,
    slug            VARCHAR(140)                 NOT NULL,
    summary         VARCHAR(300)                 NOT NULL COMMENT 'Résumé court affiché sur les cartes',
    context         TEXT                         NULL,
    work_done       TEXT                         NULL,
    learnings       TEXT                         NULL,
    role            VARCHAR(120)                 NULL     COMMENT 'Étude de cas : rôle (ex. Seul développeur, TP en binôme)',
    duration        VARCHAR(60)                  NULL     COMMENT 'Étude de cas : durée (ex. 3 mois, 1 séance)',
    outcome         VARCHAR(200)                 NULL     COMMENT 'Étude de cas : résultat, chiffré si possible',
    repo_url        VARCHAR(255)                 NULL     COMMENT 'Code source (https), ex. dépôt GitHub',
    youtube_id      CHAR(11)                     NULL     COMMENT 'Identifiant YouTube seul (jamais d''URL ni d''iframe)',
    external_url    VARCHAR(255)                 NULL,
    external_label  VARCHAR(60)                  NULL,
    status          ENUM('done','in_progress','planned') NOT NULL DEFAULT 'in_progress' COMMENT 'planned = projet futur',
    project_date    DATE                         NULL,
    is_published    TINYINT(1)                   NOT NULL DEFAULT 0 COMMENT '0 = brouillon',
    is_featured     TINYINT(1)                   NOT NULL DEFAULT 0 COMMENT '1 = mis en avant sur l''accueil',
    position        SMALLINT UNSIGNED            NOT NULL DEFAULT 0,
    created_at      DATETIME                     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME                     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_projects_slug (slug),
    KEY idx_projects_listing (section, is_published, position),
    KEY idx_projects_featured (is_featured, is_published),
    CONSTRAINT chk_projects_youtube CHECK (youtube_id IS NULL OR youtube_id REGEXP '^[A-Za-z0-9_-]{11}$')
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Liaison N-N projets <-> catégories (un projet peut être « Roblox » ET « Sci-fi »).
CREATE TABLE project_categories (
    project_id   INT UNSIGNED  NOT NULL,
    category_id  INT UNSIGNED  NOT NULL,
    PRIMARY KEY (project_id, category_id),
    KEY idx_pc_category (category_id),
    CONSTRAINT fk_pc_project  FOREIGN KEY (project_id)  REFERENCES projects (id)   ON DELETE CASCADE,
    CONSTRAINT fk_pc_category FOREIGN KEY (category_id) REFERENCES categories (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Liaison N-N projets <-> tags.
CREATE TABLE project_tags (
    project_id  INT UNSIGNED  NOT NULL,
    tag_id      INT UNSIGNED  NOT NULL,
    PRIMARY KEY (project_id, tag_id),
    KEY idx_pt_tag (tag_id),
    CONSTRAINT fk_pt_project FOREIGN KEY (project_id) REFERENCES projects (id) ON DELETE CASCADE,
    CONSTRAINT fk_pt_tag     FOREIGN KEY (tag_id)     REFERENCES tags (id)     ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Images d'un projet. Les fichiers sont ré-encodés côté serveur et renommés
-- avec un nom aléatoire. L'image de plus petite « position » sert de couverture.
CREATE TABLE project_images (
    id              INT UNSIGNED       NOT NULL AUTO_INCREMENT,
    project_id      INT UNSIGNED       NOT NULL,
    filename        VARCHAR(64)        NOT NULL COMMENT 'Grande version (ex. 3f9c…e1.webp)',
    thumb_filename  VARCHAR(64)        NOT NULL COMMENT 'Miniature (ex. 3f9c…e1-thumb.webp)',
    alt_text        VARCHAR(200)       NOT NULL DEFAULT '',
    width           SMALLINT UNSIGNED  NOT NULL,
    height          SMALLINT UNSIGNED  NOT NULL,
    position        SMALLINT UNSIGNED  NOT NULL DEFAULT 0,
    created_at      DATETIME           NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_images_filename (filename),
    KEY idx_images_project (project_id, position),
    CONSTRAINT fk_images_project FOREIGN KEY (project_id) REFERENCES projects (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
--  Parcours, compétences, à propos
-- -----------------------------------------------------------------------------

-- Entrées de la timeline (études, stages…). end_date NULL = « en cours ».
-- date_precision règle l'affichage : 'year' => « 2022 », 'month' => « mai 2023 »,
-- 'day' => « 18 mai 2023 ».
CREATE TABLE timeline_entries (
    id              INT UNSIGNED                              NOT NULL AUTO_INCREMENT,
    type            ENUM('education','internship','other')    NOT NULL,
    title           VARCHAR(150)                              NOT NULL,
    organization    VARCHAR(150)                              NOT NULL,
    location        VARCHAR(100)                              NULL,
    start_date      DATE                                      NOT NULL,
    end_date        DATE                                      NULL,
    date_precision  ENUM('day','month','year')                NOT NULL DEFAULT 'month',
    description     TEXT                                      NULL,
    is_published    TINYINT(1)                                NOT NULL DEFAULT 1,
    position        SMALLINT UNSIGNED                         NOT NULL DEFAULT 0,
    created_at      DATETIME                                  NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME                                  NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_timeline_listing (is_published, start_date),
    CONSTRAINT chk_timeline_dates CHECK (end_date IS NULL OR end_date >= start_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Compétences : trois niveaux d'organisation.
--   skill_themes      thèmes généraux (Informatique & réseaux, Développement, Langues…)
--   skill_categories  sous-catégories d'un thème (Réseau, Systèmes, Scripting / Lua…)
--   skills            compétences d'une sous-catégorie, avec ou sans niveau
-- Les trois tables sont créées dans cet ordre (clés étrangères).

-- Thèmes généraux de compétences (titres h2 de la page « Compétences »).
-- icon : clé d'icône du helper icon() (network, code, chip, globe, user, star…).
CREATE TABLE skill_themes (
    id          INT UNSIGNED       NOT NULL AUTO_INCREMENT,
    name        VARCHAR(80)        NOT NULL,
    slug        VARCHAR(90)        NOT NULL COMMENT 'ancre de la page publique : #theme-{slug}',
    icon        VARCHAR(40)        NULL,
    position    SMALLINT UNSIGNED  NOT NULL DEFAULT 0,
    created_at  DATETIME           NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME           NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_skill_themes_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sous-catégories de compétences (Réseau, Systèmes, Scripting / Lua…), rangées dans un thème.
-- icon : clé d'icône du helper icon() (mêmes valeurs que les thèmes) ; position : ordre dans le thème.
-- ON DELETE RESTRICT : on ne peut pas supprimer un thème qui contient encore des sous-catégories.
CREATE TABLE skill_categories (
    id          INT UNSIGNED       NOT NULL AUTO_INCREMENT,
    theme_id    INT UNSIGNED       NOT NULL,
    name        VARCHAR(80)        NOT NULL,
    slug        VARCHAR(90)        NOT NULL,
    icon        VARCHAR(40)        NULL,
    position    SMALLINT UNSIGNED  NOT NULL DEFAULT 0,
    created_at  DATETIME           NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME           NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_skill_categories_slug (slug),
    KEY idx_skill_categories_theme (theme_id, position),
    CONSTRAINT fk_skill_categories_theme FOREIGN KEY (theme_id) REFERENCES skill_themes (id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Compétences, avec un niveau de 1 (notions) à 5 (maîtrise).
-- level NULL : compétence affichée SANS barre de niveau (savoir-être, atouts).
-- level_label : libellé affiché à la place du libellé standard du niveau
--   (ex. « A2 » ou « Langue maternelle » pour une langue) ; NULL = libellé standard.
-- ON DELETE RESTRICT : on ne peut pas supprimer une sous-catégorie qui contient encore des compétences.
CREATE TABLE skills (
    id           INT UNSIGNED       NOT NULL AUTO_INCREMENT,
    category_id  INT UNSIGNED       NOT NULL,
    name         VARCHAR(80)        NOT NULL,
    level        TINYINT UNSIGNED   NULL COMMENT '1 à 5, NULL = sans barre de niveau',
    level_label  VARCHAR(40)        NULL COMMENT 'libellé personnalisé du niveau (A2, Langue maternelle…)',
    description  VARCHAR(255)       NULL,
    position     SMALLINT UNSIGNED  NOT NULL DEFAULT 0,
    created_at   DATETIME           NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at   DATETIME           NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_skills_category (category_id, position),
    CONSTRAINT fk_skills_category FOREIGN KEY (category_id) REFERENCES skill_categories (id) ON DELETE RESTRICT,
    CONSTRAINT chk_skills_level CHECK (level IS NULL OR level BETWEEN 1 AND 5)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Centres d'intérêt (page À propos). icon : bike, gamepad, code, shield, network, music, book…
CREATE TABLE interests (
    id           INT UNSIGNED       NOT NULL AUTO_INCREMENT,
    label        VARCHAR(80)        NOT NULL,
    description  VARCHAR(255)       NULL,
    icon         VARCHAR(40)        NULL,
    position     SMALLINT UNSIGNED  NOT NULL DEFAULT 0,
    created_at   DATETIME           NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at   DATETIME           NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
--  Contact
-- -----------------------------------------------------------------------------

-- Messages reçus via le formulaire (purgés automatiquement après 12 mois — RGPD).
CREATE TABLE messages (
    id          INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    name        VARCHAR(100)  NOT NULL,
    email       VARCHAR(254)  NOT NULL,
    subject     VARCHAR(150)  NOT NULL,
    body        TEXT          NOT NULL,
    is_read     TINYINT(1)    NOT NULL DEFAULT 0,
    mail_sent   TINYINT(1)    NOT NULL DEFAULT 0 COMMENT '1 = notification e-mail envoyée',
    created_at  DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_messages_inbox (is_read, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================================================
--  DONNÉES DE DÉPART
-- =============================================================================
--  Contenu initial du site, modifiable ensuite depuis l'administration.
--  Les textes signalés dans docs/CONTENU-A-VERIFIER.md sont des propositions
--  à relire et corriger (descriptions, détails techniques, missions de stage…).
--
--  Les identifiants sont fixés explicitement pour que les liaisons restent
--  lisibles. Les tables venant d'être recréées ci-dessus, ce bloc peut être
--  rejoué sans conflit. Les liaisons projets <-> catégories passent par une
--  jointure sur la section : une catégorie d'une autre section est ignorée.
--  Aucun compte administrateur, aucun message et aucune image ici.
-- =============================================================================

-- -----------------------------------------------------------------------------
--  Réglages (toutes les clés de App\Models\Setting::DEFAULTS)
-- -----------------------------------------------------------------------------
INSERT INTO settings (setting_key, setting_value) VALUES
('site_name',        'Alexandre Derbez'),
('site_class',       'BTS CIEL · IR'),
('accent',           'indigo'),
('hero_kicker',      '-- Bonjour, je suis'),
('hero_title',       'Étudiant BTS CIEL option IR · Cybersécurité & Réseaux'),
('hero_tagline',     'En 1re année au Campus St Jean-Baptiste de La Salle à Avignon. Je m''intéresse aux réseaux, à la sécurité des systèmes et au développement de jeux en Lua sur Roblox Studio.'),
('banner_enabled',   '1'),
('banner_title',     'Recherche de stage'),
('banner_text',      'en développement informatique / réseaux'),
('internship_start', '2027-05-17'),
('internship_end',   '2027-06-25'),
('location',         'Avignon (84)'),
('mobility',         'Avignon et alentours, en train'),
-- Liens et adresse de contact : à renseigner depuis l'administration.
('linkedin_url',     'https://www.linkedin.com/in/alexandre-derbez-9b32b4253/'),
('github_url',       'https://github.com/ADERBEZ'),
('contact_email',    ''),
('meta_description', 'Portfolio d''Alexandre Derbez, étudiant en BTS CIEL option IR à Avignon : réseaux, cybersécurité et jeux Roblox en Lua. Recherche de stage en 2026.'),
-- Date de mise à jour du CV : remplie automatiquement à l'envoi du PDF.
('cv_updated_at',    ''),
('about_text',       'Je m''appelle Alexandre Derbez et je suis en **1re année de BTS CIEL option IR** (Cybersécurité, Informatique et réseaux, Électronique, option Informatique et Réseaux) au Campus St Jean-Baptiste de La Salle à Avignon, depuis 2025. J''y ai auparavant obtenu un **Bac Pro SN option RISC** (Systèmes Numériques, Réseaux Informatiques et Systèmes Communicants).

Pendant mon Bac Pro, j''ai effectué **6 stages en maintenance informatique** : à La Salle Avignon, à la Cité scolaire Frédéric Mistral d''Avignon et au laboratoire LNC du CNRS à Marseille. J''y ai appris à diagnostiquer et dépanner des postes, à préparer du matériel pour les utilisateurs et à travailler au sein d''une équipe technique, avec rigueur et sens du service.

Ce qui me passionne le plus, ce sont **les réseaux et la cybersécurité** : comprendre comment les machines communiquent, comment on organise et protège un réseau, et comment on sécurise un système. Le BTS me permet d''approfondir ces sujets en cours et en travaux pratiques.

En parallèle, je développe des jeux sur **Roblox Studio**, entièrement scriptés en **Lua**, objets compris. C''est un excellent terrain d''apprentissage : logique client / serveur, sauvegarde des données, interfaces, et surtout le réflexe de toujours vérifier côté serveur ce qu''envoie le joueur. Pour décrocher de l''écran, je pratique le **VTT**.

Je recherche actuellement un **stage en développement informatique ou en réseaux, du 18 mai au 26 juin 2026**. N''hésitez pas à me contacter : je serai ravi d''échanger sur vos projets.'),
('legal_publisher',  'Alexandre Derbez'),
('legal_host',       'Hostinger International Ltd.
61 Lordou Vironos Street, 6023 Larnaca, Chypre
https://www.hostinger.fr');

-- -----------------------------------------------------------------------------
--  Catégories de projets
--    section game : 1 Roblox · 2 Sci-fi & temporel · 3 Systèmes de jeu · 4 Autres
--    section tech : 5 Réseau · 6 Cybersécurité · 7 Systèmes · 8 TP & CTF
-- -----------------------------------------------------------------------------
INSERT INTO categories (id, section, name, slug, description, position) VALUES
(1, 'game', 'Roblox',            'roblox',          'Jeux et systèmes développés sur Roblox Studio, entièrement scriptés en Lua.', 1),
(2, 'game', 'Sci-fi & temporel', 'sci-fi-temporel', 'Projets autour de la science-fiction et du voyage dans le temps.', 2),
(3, 'game', 'Systèmes de jeu',   'systemes-de-jeu', 'Mécaniques complètes : progression, sauvegarde, classements, interfaces.', 3),
(4, 'game', 'Autres',            'autres',          'Autres projets de jeu.', 4),
(5, 'tech', 'Réseau',            'reseau',          'Conception, configuration et dépannage de réseaux.', 1),
(6, 'tech', 'Cybersécurité',     'cybersecurite',   'Sécurisation des systèmes et des réseaux, analyse et bonnes pratiques.', 2),
(7, 'tech', 'Systèmes',          'systemes',        'Systèmes d''exploitation, administration et fonctionnement bas niveau.', 3),
(8, 'tech', 'TP & CTF',          'tp-ctf',          'Travaux pratiques du BTS et défis de sécurité (Capture The Flag).', 4);

-- -----------------------------------------------------------------------------
--  Tags (technologies), partagés entre les sections
-- -----------------------------------------------------------------------------
INSERT INTO tags (id, name, slug) VALUES
-- Développement Roblox
( 1, 'Lua',            'lua'),
( 2, 'Luau',           'luau'),
( 3, 'Roblox Studio',  'roblox-studio'),
( 4, 'DataStore',      'datastore'),
( 5, 'RemoteEvents',   'remoteevents'),
( 6, 'ModuleScripts',  'modulescripts'),
( 7, 'TweenService',   'tweenservice'),
( 8, 'Interface (UI)', 'interface-ui'),
( 9, 'Physique',       'physique'),
(10, 'Raycast',        'raycast'),
-- Réseaux, systèmes et outils
(11, 'Réseau',         'reseau'),
(12, 'Linux',          'linux'),
(13, 'Windows',        'windows'),
(14, 'Cisco',          'cisco'),
(15, 'Packet Tracer',  'packet-tracer'),
(16, 'Wireshark',      'wireshark'),
(17, 'Git',            'git'),
(18, 'OS',             'os'),
-- Labs (travaux pratiques)
(19, 'tcpdump', 'tcpdump'),
(20, 'nmap', 'nmap'),
(21, 'netcat', 'netcat'),
(22, 'Python', 'python'),
(23, 'Scapy', 'scapy'),
(24, 'GitHub', 'github'),
(25, 'ESP32', 'esp32'),
(26, 'Wokwi', 'wokwi'),
(27, 'C/C++', 'c-cpp');

-- -----------------------------------------------------------------------------
--  Projets de jeux (section game)
--    1 TARDIS · 2 Portail du TVA · 3 Cardverse · 4 OS Fondationnaire (brouillon)
--    12 Site Protégé-01 (projet d'équipe, plus bas après les labs)
-- -----------------------------------------------------------------------------

-- 1. TARDIS (publié, mis en avant)
INSERT INTO projects (id, section, title, slug, summary, context, work_done, learnings,
                      youtube_id, external_url, external_label, status, project_date,
                      is_published, is_featured, position) VALUES
(1, 'game', 'TARDIS', 'tardis',
'Machine à voyager dans le temps inspirée de Doctor Who : un intérieur plus grand que l''extérieur, une console de pilotage interactive et une séquence complète de dématérialisation puis de rematérialisation, le tout scripté en Lua.',
'Le TARDIS est la machine à voyager dans le temps de la série britannique *Doctor Who* : une cabine de police bleue, célèbre pour être « plus grande à l''intérieur qu''à l''extérieur ». J''ai voulu recréer cet objet emblématique dans Roblox Studio, pour qu''un joueur puisse entrer dans la cabine, piloter la machine depuis sa console et la voir disparaître puis réapparaître ailleurs.

Ce projet m''intéressait parce qu''il pose plusieurs vrais problèmes techniques :

- donner l''illusion d''un intérieur immense dans une cabine minuscule ;
- rendre une console interactive utilisable par plusieurs joueurs en même temps ;
- synchroniser une animation longue, la dématérialisation, entre le serveur et tous les joueurs ;
- garder le contrôle côté serveur, pour qu''un joueur ne puisse pas déclencher un voyage ou modifier l''état de la machine en trichant.

Comme tous mes jeux, le TARDIS est **entièrement scripté en Lua** (le Luau de Roblox), objets compris : les commandes, les portes, les effets et la logique de vol sont codés par mes soins.

C''est aussi un projet de passionné : j''ai cherché à retrouver l''ambiance de la série dans la salle de contrôle, tout en gardant un fonctionnement simple à prendre en main pour un joueur qui ne la connaît pas.',
'### L''intérieur plus grand que l''extérieur

L''intérieur n''est pas réellement dans la cabine : c''est une salle de contrôle construite à part, à l''écart de la carte. Quand un joueur franchit la porte, un script serveur détecte son entrée et le téléporte dans la salle en modifiant le `CFrame` de son personnage. À la sortie, l''opération inverse le replace devant la cabine, à l''endroit où elle se trouve à ce moment-là.

### La console de pilotage

- Chaque commande de la console (leviers, boutons, choix de la destination) réagit à l''aide d''un `ProximityPrompt` ou d''un `ClickDetector`.
- L''action est transmise au serveur par un `RemoteEvent`. Le serveur **vérifie** que le joueur se trouve bien dans la salle de contrôle, que la machine n''est pas déjà en vol et que la demande est cohérente avant d''agir.
- L''état de la machine (au sol, en dématérialisation, en vol, en rematérialisation) est centralisé dans un `ModuleScript` qui joue le rôle de machine à états : une action n''est acceptée que dans l''état prévu.

### Dématérialisation et rematérialisation

La séquence fait clignoter puis disparaître progressivement la cabine extérieure grâce à `TweenService`, qui anime la transparence des pièces, avec des effets sonores et lumineux dans la salle de contrôle. Le serveur déplace ensuite la cabine à sa nouvelle position, puis la séquence inverse la fait réapparaître. Les effets purement visuels sont joués par des `LocalScript` côté client, sur ordre du serveur, pour rester fluides.

### Interface

Une petite interface (`ScreenGui`) affiche aux joueurs présents dans la salle l''état de la machine et la destination choisie.',
'Ce projet m''a surtout appris à raisonner en **client / serveur**. Dans Roblox, tout ce qui s''exécute sur l''appareil du joueur peut être modifié par un tricheur. La règle que j''en retiens : ne jamais faire confiance au client. Le client demande, le serveur vérifie et décide.

Ce que je retiens en particulier :

- **La validation côté serveur** : chaque `RemoteEvent` reçu est contrôlé (qui l''envoie, depuis où, dans quel état se trouve la machine). C''est le même réflexe qu''en cybersécurité : filtrer et valider toute entrée.
- **La machine à états** : modéliser le TARDIS comme une suite d''états bien définis évite toute une famille de bugs, comme un double déclenchement ou un joueur bloqué en plein vol.
- **Les `CFrame`** : positionner et orienter des objets et des personnages dans l''espace 3D, et réaliser des téléportations propres.
- **La séparation des rôles** : la logique dans des `ModuleScript` réutilisables, les effets visuels dans des `LocalScript`, les décisions dans des scripts serveur.
- **Les animations avec `TweenService`** : enchaîner des animations sans bloquer le reste du jeu.

Si je devais recommencer, je commenterais davantage mon code dès le départ et je découperais encore plus les modules, afin de pouvoir réutiliser la console et la machine à états dans d''autres projets. J''ai aussi compris qu''un projet ambitieux se construit par étapes : d''abord une version simple qui fonctionne, ensuite les effets et les finitions.',
NULL, NULL, NULL, 'in_progress', NULL, 1, 1, 1);

-- 2. Portail du TVA (publié, mis en avant)
INSERT INTO projects (id, section, title, slug, summary, context, work_done, learnings,
                      youtube_id, external_url, external_label, status, project_date,
                      is_published, is_featured, position) VALUES
(2, 'game', 'Portail du TVA', 'portail-du-tva',
'Portail temporel inspiré du TVA de la série Loki : ouverture animée du portail, effets visuels synchronisés pour tous les joueurs et téléportation fiable, entièrement scripté en Lua.',
'Dans la série *Loki*, le TVA (Tribunal des Variations Anachroniques, *Time Variance Authority* en version originale) utilise des portails temporels pour se déplacer d''une époque à l''autre : une porte lumineuse s''ouvre, les agents la traversent et réapparaissent ailleurs. J''ai voulu reproduire ce portail dans Roblox Studio, avec une ouverture spectaculaire et une téléportation fiable des joueurs.

Comme le TARDIS, c''est un projet autour du voyage dans le temps, mais l''objectif est différent : ici, on ne pilote pas un véhicule, on ouvre un passage que les joueurs franchissent. Les difficultés principales étaient :

- rendre l''ouverture du portail crédible et fluide, de la même façon pour tous les joueurs ;
- téléporter un ou plusieurs joueurs sans les bloquer dans le décor ni les faire tomber ;
- empêcher qu''un joueur ouvre un portail ou se téléporte là où il ne devrait pas ;
- gérer la fermeture du portail et les cas limites : joueur qui quitte la partie pendant le passage, portail déjà ouvert, demandes répétées.

Comme pour mes autres jeux, tout est **scripté en Lua**, de l''objet qui ouvre le portail jusqu''aux effets visuels.',
'### Ouverture animée du portail

L''ouverture est découpée en étapes : apparition d''un point lumineux, agrandissement du cercle, puis stabilisation du portail. Chaque étape est une animation `TweenService` sur la taille, la transparence et la couleur des pièces, complétée par des particules (`ParticleEmitter`), des lumières (`PointLight`) et des sons. Le serveur décide de l''ouverture et prévient les clients ; les effets les plus lourds sont joués localement par un `LocalScript` pour garder un rendu fluide.

### Déclenchement et contrôles côté serveur

- Le portail s''ouvre depuis un objet ou une commande prévus pour cela ; la demande passe par un `RemoteEvent`.
- Le serveur vérifie que le joueur a le droit d''ouvrir le portail, qu''il se trouve à proximité et qu''un délai minimum entre deux ouvertures est respecté, pour éviter les abus.
- Un portail ne peut pas être ouvert deux fois en même temps : son état (fermé, en ouverture, ouvert, en fermeture) est suivi par le serveur.

### Téléportation des joueurs

Quand un joueur traverse le portail, une zone de détection placée dans l''ouverture prévient le serveur. Celui-ci vérifie que le portail est bien ouvert, puis déplace le personnage en modifiant le `CFrame` de son `HumanoidRootPart` vers le point d''arrivée, légèrement décalé pour que plusieurs joueurs n''apparaissent pas au même endroit. Côté client, un court fondu à l''écran masque le déplacement.

### Fermeture

Après un temps défini, le portail se referme avec l''animation inverse et revient à l''état fermé, prêt pour une nouvelle ouverture.',
'Ce projet m''a appris à **synchroniser** un effet entre le serveur et tous les joueurs. Si chaque client lance l''animation à son propre rythme, tout le monde ne voit pas la même chose au même moment. J''ai compris l''intérêt de laisser le serveur décider *quand* les choses se passent, et les clients décider *comment* elles s''affichent.

Les points clés que je retiens :

- **Ne jamais faire confiance au client** : un tricheur peut envoyer n''importe quel `RemoteEvent` à n''importe quel moment. La vérification de la position, de l''état du portail et du délai entre deux demandes se fait donc côté serveur.
- **Limiter la fréquence des requêtes** : c''est le même principe que la protection contre le brute-force ou le spam sur un site web.
- **Penser aux cas limites** : un joueur qui se déconnecte pendant la téléportation, deux joueurs qui entrent en même temps, un portail qui se ferme au moment où quelqu''un arrive.
- **Les performances** : trop de particules et d''effets simultanés peuvent ralentir les appareils modestes, notamment les téléphones. J''ai appris à doser les effets.
- **La téléportation avec les `CFrame`** : maîtriser la position et l''orientation à l''arrivée, sans que le personnage reste coincé.

Ce sont des réflexes qui me servent directement en BTS CIEL : valider les entrées, limiter les abus et prévoir les erreurs avant qu''elles n''arrivent.',
NULL, NULL, NULL, 'in_progress', NULL, 1, 1, 2);

-- 3. Cardverse (publié, mis en avant, terminé)
INSERT INTO projects (id, section, title, slug, summary, context, work_done, learnings,
                      youtube_id, external_url, external_label, status, project_date,
                      is_published, is_featured, position) VALUES
(3, 'game', 'Cardverse', 'cardverse',
'Jeu mobile de cartes à collectionner sur Roblox : des anomalies issues de différentes factions et éléments, une progression par XP, missions, saisons et classements, une boutique, et une logique de jeu contrôlée par le serveur.',
'Cardverse est un jeu de cartes à collectionner que j''ai développé sur Roblox Studio, pensé d''abord pour le jeu sur **téléphone**. Chaque carte représente une **anomalie**, rattachée à une **faction** et à un **élément**. Le joueur rassemble ses cartes, accomplit des **missions**, gagne de l''**expérience (XP)** pour progresser, dépense ses gains dans une **boutique** et se mesure aux autres dans des **classements** renouvelés à chaque **saison**.

C''est mon projet le plus orienté « systèmes » : il y a moins d''effets visuels que dans le TARDIS ou le Portail du TVA, mais beaucoup plus de données à gérer et à protéger. Un jeu de collection n''a d''intérêt que si la progression est fiable : un joueur ne doit ni perdre ses cartes, ni pouvoir s''en attribuer en trichant.

Les objectifs que je me suis fixés :

- une collection de cartes sauvegardée et retrouvée à chaque connexion ;
- des factions et des éléments qui donnent une identité aux cartes et orientent la stratégie ;
- des missions qui guident la progression ;
- une boutique pour obtenir de nouvelles cartes ;
- une progression par niveaux (XP) claire et motivante ;
- des saisons, pour relancer régulièrement l''intérêt du jeu ;
- des classements entre joueurs, mis à jour automatiquement ;
- une interface lisible sur ordinateur comme sur téléphone.

Comme mes autres jeux, Cardverse est **entièrement scripté en Lua**, cartes et objets compris : chaque carte est décrite par des données, et le jeu s''appuie sur ces données plutôt que sur des objets assemblés à la main.',
'### Les cartes et les factions

Les cartes sont décrites dans des `ModuleScript`, sous forme de tables Lua (nom, faction, rareté, caractéristiques). Le reste du jeu lit ces tables : ajouter une carte revient à ajouter une entrée, sans toucher au code des mécaniques. Les factions sont définies de la même façon, ce qui permet de filtrer la collection et d''appliquer des règles propres à chaque faction.

### Progression XP et sauvegarde

- Les gains d''XP et les montées de niveau sont **calculés uniquement par le serveur** : le client se contente d''afficher le résultat.
- La collection, le niveau et l''XP de chaque joueur sont enregistrés avec `DataStoreService` : chargement à l''arrivée du joueur, sauvegarde à son départ et à intervalles réguliers.
- Les appels au DataStore sont protégés par `pcall`, avec de nouvelles tentatives en cas d''échec, pour ne pas perdre de données si le service est momentanément indisponible.

### Saisons et classements

Les classements reposent sur un `OrderedDataStore`, qui renvoie directement les meilleurs scores déjà triés. Chaque saison utilise sa propre clé de classement : à la fin d''une saison, un nouveau classement démarre sans effacer l''historique.

### Communication client / serveur

Les actions du joueur (consulter sa collection, jouer une carte, réclamer une récompense) passent par des `RemoteEvent` et des `RemoteFunction`. Le serveur vérifie systématiquement que le joueur possède bien la carte, que l''action est permise à ce moment et que les valeurs reçues sont cohérentes.

### Interface

L''interface (collection, profil, classement) est construite avec des `ScreenGui` et animée avec `TweenService`. Elle s''adapte à la taille de l''écran grâce aux outils de mise en page de Roblox (`UIGridLayout`, `UIListLayout`, `UIAspectRatioConstraint`).',
'Cardverse m''a appris à **concevoir avant de coder**. Avec autant de données (cartes, factions, XP, saisons), improviser mène vite à un code difficile à maintenir. J''ai appris à séparer les données (les tables des cartes) de la logique (les règles du jeu), et la logique de l''affichage (l''interface).

Ce que je retiens :

- **La persistance des données** : sauvegarder correctement, gérer les échecs du service, éviter d''écraser une sauvegarde récente par une plus ancienne. C''est une première approche concrète de la fiabilité d''un système.
- **La sécurité d''une économie de jeu** : dans un jeu de collection, la triche vise surtout les récompenses. Tout ce qui crée de la valeur (XP, cartes) est donc décidé par le serveur, jamais par le client.
- **Le tri et le classement** : l''`OrderedDataStore` m''a fait comprendre l''intérêt de choisir une structure de données adaptée à la question que l''on veut poser.
- **Les `ModuleScript`** : partager du code et des données entre plusieurs scripts sans les dupliquer.
- **Une interface adaptative** : un même écran doit rester utilisable sur un grand moniteur comme sur un téléphone.

Ces notions (données structurées, sauvegarde, contrôle des accès, validation des entrées) sont exactement celles que je retrouve en BTS, côté réseaux comme côté développement. Cardverse est aussi le projet sur lequel j''ai le plus appris à corriger et améliorer un code existant plutôt qu''à tout réécrire.',
NULL, NULL, NULL, 'done', NULL, 1, 1, 3);

-- 4. OS Fondationnaire (BROUILLON : description à rédiger par Alexandre)
INSERT INTO projects (id, section, title, slug, summary, context, work_done, learnings,
                      youtube_id, external_url, external_label, status, project_date,
                      is_published, is_featured, position) VALUES
(4, 'game', 'OS Fondationnaire', 'os-fondationnaire',
'Description à compléter depuis l''administration.',
'À compléter : à quoi sert cet OS dans le jeu ?

- À compléter : dans quel jeu ou quelle expérience Roblox est-il utilisé ?
- À compléter : d''où vient le nom « Fondationnaire » (univers, inspiration) ?
- À compléter : qui l''utilise (tous les joueurs, un rôle particulier) et pour faire quoi ?',
'À compléter : qu''as-tu codé, et comment ?

- À compléter : quelles fonctionnalités (fenêtres, applications, connexion, terminal…) ?
- À compléter : comment l''interface est-elle construite (`ScreenGui`, `SurfaceGui`…) ?
- À compléter : quels échanges client / serveur (`RemoteEvent`) et quelles vérifications côté serveur ?
- À compléter : des données sont-elles sauvegardées (`DataStoreService`) ?',
'À compléter : qu''as-tu appris en réalisant ce projet ?

- À compléter : la principale difficulté rencontrée et la façon dont tu l''as résolue.
- À compléter : ce que tu ferais différemment aujourd''hui.
- À compléter : les compétences réutilisables en BTS CIEL ou en stage.',
NULL, NULL, NULL, 'in_progress', NULL, 0, 1, 4);

-- -----------------------------------------------------------------------------
--  Projets techniques (section tech)
--    5 Réalisation d'un système d'exploitation aidé de l'IA (projet futur, publié)
-- -----------------------------------------------------------------------------
INSERT INTO projects (id, section, title, slug, summary, context, work_done, learnings,
                      youtube_id, external_url, external_label, status, project_date,
                      is_published, is_featured, position) VALUES
(5, 'tech', 'Réalisation d''un système d''exploitation aidé de l''IA', 'systeme-d-exploitation-aide-de-l-ia',
'Projet futur : concevoir mon propre système d''exploitation, en m''appuyant sur l''intelligence artificielle comme assistant pour apprendre et développer.',
'Après avoir découvert le fonctionnement des ordinateurs en maintenance informatique puis en BTS CIEL, je veux comprendre ce qui se passe au plus bas niveau en réalisant moi-même un **système d''exploitation**.

L''intelligence artificielle me servira d''**assistant** : pour expliquer les notions, relire mon code et m''aider à avancer, tout en gardant la compréhension de chaque étape.

Ce projet n''a pas encore commencé : cette page sera complétée au fil de sa réalisation.',
NULL,
NULL,
NULL, NULL, NULL, 'planned', NULL, 1, 1, 1);

-- -----------------------------------------------------------------------------
--  Labs : travaux pratiques du BTS CIEL (section tech, catégorie « TP & CTF »)
--    6 à 11 : rédigés d'après les TP d'Alexandre (voir docs/CONTENU-A-VERIFIER.md)
-- -----------------------------------------------------------------------------
INSERT INTO projects (id, section, title, slug, summary, context, work_done, learnings,
                      role, duration, outcome, repo_url,
                      youtube_id, external_url, external_label, status, project_date,
                      is_published, is_featured, position) VALUES
(6, 'tech', 'Interface réseau, ports et services sous Linux', 'interface-ports-services-linux',
'Relevé de l''état du lien physique avec ethtool, puis identification des services et ports ouverts d''un poste Linux avec ss, nmap et netcat.',
'Première partie du TP Réseau n°1, sur un poste Linux de la salle. L''objectif était de vérifier l''interface réseau et son lien physique, puis de repérer quels services écoutent sur la machine et sur quels ports, uniquement en ligne de commande (`ethtool`, `ss`, `nmap`, `nc`).',
'### Lien physique
- J''ai relevé avec `ethtool` : **100 Mb/s**, **full duplex**, auto-négociation active, port paire torsadée, lien détecté.

### Services et ports
- `grep -w "https" /etc/services` : le service HTTPS utilise le port **443/tcp**.
- `ss -tulpn` : liste des sockets TCP et UDP en écoute, en IPv4 et IPv6.
- J''ai repéré le résolveur DNS local sur `127.0.0.53:53`, à la fois en **TCP** (LISTEN) et en **UDP**.

### Tests de ports
- `nc -zv <serveur> 80` : connexion réussie. `nc -zv <serveur> 443` : connexion refusée.
- `nmap 127.0.0.1` : **7 ports ouverts** (21 ftp, 22 ssh, 80 http, 111 rpcbind, 631 ipp, 2049 nfs, 3306 mysql), 993 fermés.

### Vérification
- Les ports 21, 22 et 631 trouvés par nmap apparaissent aussi dans la sortie de `ss`.',
'- Contrôler la couche physique (débit, duplex, lien) avant de chercher une panne plus haut.
- Associer un service, un port et un protocole de transport.
- Un même service peut écouter en TCP et en UDP (DNS, port 53).
- Utiliser `nc` et `nmap` pour connaître les ports réellement exposés d''une machine.',
'TP de BTS CIEL', NULL, '7 ports ouverts identifiés et recoupés entre nmap et ss', NULL,
NULL, NULL, NULL, 'done', '2026-10-01', 1, 0, 2),
(7, 'tech', 'Capture et analyse de trames avec tcpdump et Wireshark', 'capture-trames-tcpdump-wireshark',
'Capture de trafic ICMP, DNS et HTTP avec tcpdump, décodage des en-têtes Ethernet, IP et TCP, puis analyse d''un fichier pcap suspect avec Wireshark.',
'Étape 5 du TP Réseau n°1. Sur un poste Linux de la salle, j''ai capturé le trafic réel avec `tcpdump` pour observer l''encapsulation (Ethernet, IP, ICMP/UDP/TCP), puis analysé des fichiers de capture avec Wireshark. La dernière partie était une mise en situation : analyser un fichier `challenge.pcap` pour vérifier si un serveur web subissait une attaque.',
'### Ethernet et ICMP
- `tcpdump -D` : interface de la salle `enp0s3`.
- `sudo tcpdump -i enp0s3 -e -n icmp` pendant un ping vers 8.8.8.8 : MAC source et destination, EtherType `0x0800` (IPv4).
- En comparant un ping vers 8.8.8.8 et un ping vers la passerelle (192.168.49.253), la **MAC de destination reste celle de la passerelle**. Seule l''IP de destination change.
- Le FCS n''apparaît pas : la trame fait 98 octets (14 + 20 + 8 + 56). La carte réseau vérifie le FCS et le retire avant de transmettre la trame.

### En-tête IP
- Avec `-XX`, j''ai décodé l''hexadécimal : `45` donne version 4 et IHL 5 (20 octets), `c0 a8 34 27` donne 192.168.52.39.
- Avec `-v` : TTL 64, protocole ICMP (1). Codes protocole : TCP = 6, UDP = 17.

### DNS et HTTP
- `sudo tcpdump -n -vvv port 53` pendant `host www.cisco.com` : requête et réponse en **UDP** vers le serveur DNS, chaîne de **CNAME** puis enregistrement A.
- Requête HTTP tapée à la main avec `printf ''GET / HTTP/1.1...'' | nc -4 example.com 80`, capturée avec `tcpdump -w capture_http.pcap port 80` et relue avec `tcpdump -r`.
- Handshake identifié (SYN, SYN-ACK, ACK avec les numéros de séquence) et **13 trames** comptées : 3 d''ouverture, 7 d''échange, 3 de fermeture.
- Wireshark, *Suivre > Flux TCP* : échange reconstitué (`HTTP/1.1 200 OK`, `Server: cloudflare`).

### Mise en situation : challenge.pcap
- Serveur : `192.168.20.10:8080`.
- Requêtes vers `/login` : GET, puis HEAD, puis POST. `Content-Length: 3622` pour l''index.
- Le mot de passe du client apparaît **en clair** dans le `POST /login`.',
'- Distinguer l''adresse MAC (prochain saut) de l''adresse IP (destination finale).
- Lire un en-tête IPv4 directement en hexadécimal.
- Reconnaître DNS sur UDP/53, HTTP sur TCP, et les phases d''une connexion TCP.
- Capturer avec tcpdump, reconstituer un flux avec Wireshark.
- J''ai constaté qu''un identifiant envoyé en HTTP se lit dans une capture : d''où l''intérêt du chiffrement.',
'TP de BTS CIEL', 'Plusieurs séances', 'Échange HTTP reconstitué et mot de passe en clair repéré dans une capture', NULL,
NULL, NULL, NULL, 'done', '2026-11-01', 1, 0, 3),
(8, 'tech', 'Forger et envoyer des paquets ICMP et DNS avec Scapy', 'forger-paquets-scapy',
'Construction couche par couche de paquets ICMP et DNS en Python avec Scapy, envoi, lecture des réponses et capture de trafic avec sniff().',
'Étape 6 du TP Réseau n°1. J''ai utilisé la bibliothèque Python **Scapy** (`python -m scapy`) sur un poste Windows pour construire des paquets champ par champ, les envoyer sur le réseau de la salle et analyser les réponses.',
'### Construire un paquet
- `paquet = IP(dst="127.0.0.1") / ICMP()`, puis `.show()`, `hexdump()` et `ls()` : ttl = 64, proto = icmp (1), ICMP type 8.
- Avant l''envoi, `len` et `chksum` valent `None` : Scapy les calcule à l''émission.

### Envoyer et recevoir
- `sr1(IP(dst="127.0.0.1") / ICMP(), timeout=3)` : réponse `echo-reply`.
- `IP(dst="192.168.49.253")/ICMP()/"Bonjour"` vers la passerelle : la réponse renvoie la charge `b''Bonjour''` et `.src` vaut bien 192.168.49.253.

### Requête DNS forgée
- `IP(dst="192.168.48.250") / UDP(dport=53) / DNS(rd=1, qd=DNSQR(qname="www.lasalle84.net"))`, envoyée avec `sr1()`.
- `ancount` = 1, `rdata` = **128.65.195.96** (type A, TTL 300).

### Capturer
- `sniff(iface=..., filter="icmp", count=2)` sur l''interface de la route par défaut (`conf.route.route("0.0.0.0")[0]`) pendant `ping -n 2 8.8.8.8` : echo-request et echo-reply capturés.

### Vérification
- `nslookup` donne la même adresse IPv4 que ma requête Scapy.',
'- Visualiser l''encapsulation en empilant les couches avec `/`.
- Voir les champs calculés automatiquement à l''envoi (longueur, checksum).
- Construire une requête DNS à la main et lire `ancount` et `rdata`.
- Disposer d''un outil pour générer un trafic précis, utile pour tester un réseau ou un filtrage.',
'TP de BTS CIEL', NULL, 'Requête DNS forgée à la main, même réponse que nslookup', NULL,
NULL, NULL, NULL, 'done', NULL, 1, 0, 4),
(9, 'tech', 'Premiers pas avec Git et GitHub : dépôt, commit, tag et push', 'git-github-premiers-pas',
'Configuration de Git, création d''un dépôt local, étiquette de version, puis clone, commit et push vers un dépôt distant GitHub.',
'TP Programmation n°2, sur un poste Linux de la salle. L''objectif était de prendre en main la gestion de versions : configurer Git, versionner un petit projet C++ documenté en Markdown, marquer une version, puis synchroniser le travail avec un dépôt distant sur GitHub.',
'### Configuration
- `git --version` (2.25.1), puis `cat ~/.gitconfig` et `git config --list` : nom, e-mail, éditeur `vim`, couleurs.

### Dépôt local
- `mkdir tp2-git`, puis lecture des droits avec `ls -ld` : `drwxrwxr-x` (répertoire, rwx pour le propriétaire et le groupe, r-x pour les autres).
- `git init`, puis vérification du dossier `.git` avec `ls -al` et `tree -L 1 .git`.

### Version 1.0
- `git tag -a 1.0 -m ''La version 1.0''`, puis `git tag` et `git show 1.0` : le tag pointe sur le commit qui ajoute le `README.md` (instructions `g++`).

### GitHub
- `git clone` du dépôt distant, puis `git status` : `.gitignore`, `README.md` et `bienvenue.cpp` non suivis.
- `git add README.md` et `git commit -m "Ajout de README.md"` (commit racine).
- Vérification que la modification faite sur le dépôt distant apparaît dans le README local.
- Remplacement du README, puis `git push` : 5 objets envoyés, `git status` à jour avec `origin/master`.

### Bilan
- Tableau des notions (commit, index, HEAD, tag, origin) et des commandes associées.',
'- Le cycle répertoire de travail → index → commit → dépôt distant.
- Lire les permissions Unix d''un répertoire.
- Marquer une version avec un tag annoté.
- Interpréter `git status` et synchroniser avec un dépôt distant.',
'TP de BTS CIEL', '2 séances', 'Dépôt versionné, version 1.0 étiquetée et envoyée sur GitHub', NULL,
NULL, NULL, NULL, 'done', '2026-10-01', 1, 0, 5),
(10, 'tech', 'ESP32 sur Wokwi : mesure de température et LED d''alerte', 'esp32-wokwi-temperature-led',
'Simulation sur Wokwi d''un ESP32 qui lit une thermistance CTN, affiche la température et pilote une LED rouge puis une LED RGB selon des seuils.',
'Séance 2 du co-enseignement STI / Physique. Sans matériel, avec le simulateur en ligne **Wokwi**, j''ai programmé un ESP32 (C/C++, framework Arduino) pour lire un capteur de température analogique et signaler la température avec des LED.',
'### Recherche et calculs
- ESP32-WROOM (≈ 3 € le module) comparé au Raspberry Pi Pico 2 W (≈ 7 €) : nombre de GPIO, entrées analogiques en CAN 12 bits.
- Résistance série de la LED : I = (3,3 - 2) / 220 ≈ 6 mA. Clignotement 500 ms / 500 ms : f = 1 Hz.
- CTN : résistance non proportionnelle, décroissante (β = 3950 K), 10 kΩ à 25 °C.

### Montage et programme
- Capteur NTC : VCC sur 3V3, GND, OUT sur **GPIO 34**.
- `analogReadResolution(12)`, conversion de 0 à 4095 en °C (1023 remplacé par 4095), affichage série à 115200 bauds.
- LED rouge sur GPIO 2 (220 Ω), allumée au-dessus de 30 °C.
- LED RGB à cathode commune sur GPIO 25/26/27 : bleu < 18 °C, vert de 18 à 26 °C, rouge > 26 °C.

### Vérification
- 10, 24, 25 et 35 °C réglés dans Wokwi et correctement affichés. LED rouge allumée à 35 °C, éteinte à 25 °C. RGB : bleu à 10 °C, vert à 24 °C, rouge à 35 °C.',
'- Adapter une formule à la résolution du CAN.
- Dimensionner la résistance d''une LED avec la loi d''Ohm.
- Structurer un programme `setup()` / `loop()` avec des seuils.
- Valider un montage en simulation avant le matériel.',
'TP de BTS CIEL', NULL, 'Seuils vérifiés en simulation à 10, 24, 25 et 35 °C', NULL,
NULL, NULL, NULL, 'done', NULL, 1, 0, 6),
(11, 'tech', 'Chaîne de compilation C++ sous Linux : de la source à l''exécutable', 'compilation-cpp-linux',
'Premier programme C++ compilé en deux étapes avec g++, analyse des fichiers produits (objdump, ldd), correction d''un programme et archivage tar/gzip.',
'TP n°1 de programmation, sur un poste Linux (Ubuntu, g++ 9.4.0). L''objectif était de travailler en ligne de commande, d''écrire un premier programme C++ et de comprendre chaque étape de la fabrication d''un exécutable.',
'### Fichiers
- `mkdir`, `touch`, `ls -l`, `file`, `stat`, puis `mv` pour renommer le fichier en `.cpp`.

### Compilation
- `g++ -Wall -c hello-world.cpp` produit le fichier objet `.o`. `g++ -Wall -o hello-world.out hello-world.o` produit l''exécutable, qui affiche `Hello world!`.

### Analyse
- `file` sur la source, l''objet et l''exécutable. `hexdump -C` sur la source. `objdump -d` sur l''objet (elf64-x86-64). `ldd` sur l''exécutable (`libstdc++`, `libc`).

### Évolution et correction
- Version 2 avec `cin` et une boucle `for`, testée avec 5.
- Programme corrigé, compilé avec `-Wall` : 10 / 3 = 3, reste 1, division réelle 3.33333.

### Archivage
- `tar -cvf`, `gzip` (de 40 à 4 blocs), puis test de l''extraction dans `/tmp`.',
'- Distinguer compilation et édition de liens.
- Inspecter des fichiers avec `file`, `hexdump`, `objdump`, `ldd`.
- Division entière et division réelle en C++.
- Archiver et vérifier une archive avec `tar` et `gzip`.',
'TP de BTS CIEL', '1 séance', 'Exécutable construit en deux étapes, puis analysé avec objdump et ldd', NULL,
NULL, NULL, NULL, 'done', '2025-10-01', 1, 0, 7);

-- -----------------------------------------------------------------------------
--  12. Site Protégé-01 : jeu de roleplay en équipe (Studio Opex), en cours.
--  Rédigé d'après les notes d'Alexandre (voir docs/CONTENU-A-VERIFIER.md).
-- -----------------------------------------------------------------------------
INSERT INTO projects (id, section, title, slug, summary, context, work_done, learnings,
                      role, duration, outcome, repo_url,
                      youtube_id, external_url, external_label, status, project_date,
                      is_published, is_featured, position) VALUES
(12, 'game', 'Site Protégé-01', 'site-protege-01',
'Développement en équipe d''un jeu de roleplay inspiré de l''univers SCP sur Roblox : zones de confinement, équipes et apparition des joueurs, interface de modération et système de portes à cartes d''accès.',
'Site Protégé-01 est un jeu de **roleplay** sur Roblox inspiré de l''univers **SCP**, une fondation fictive qui confine des objets et des créatures anormales. Je le développe depuis février 2026 au sein de l''équipe **Studio Opex**, avec d''autres développeurs et constructeurs.

Le travail est découpé en tâches suivies dans un tableau partagé : chacun prend en charge une partie (construire une zone, scripter un système) puis la fait valider par l''équipe avant de l''intégrer au jeu.

Objectifs du jeu :

- des zones de confinement de niveaux différents (léger, moyen, élevé) que les joueurs parcourent selon leur rôle ;
- des équipes reconnaissables, avec leur couleur et leur point d''apparition ;
- des portes qui ne s''ouvrent qu''avec la bonne carte d''accès ;
- des outils de modération pour l''équipe d''encadrement (staff).',
'### Constructions
- Zones de confinement **léger**, **moyen** et **élevé**.
- Porte principale (« gate-alpha »), **bunker alpha**, **zone administrative** et zone d''apparition (spawn).

### Équipes et apparition (terminé)
- Création des équipes (`Teams`) avec leur couleur.
- Choix du point d''apparition selon l''équipe du joueur.

### Interface de modération (en cours)
- Interface graphique pour le staff, construite autour du système d''administration **Adonis**.

### Portes et cartes d''accès (en cours)
- Une porte s''ouvre selon la carte d''accès du joueur. La décision est prise par le **serveur**, jamais par le client.

### Sur d''autres serveurs de roleplay
- Environ **200 couleurs** associées aux TeamTags (étiquettes d''équipe).
- Une **matrice de permissions** pour **55 rôles** : quel rôle peut ouvrir quelle porte.
- Participation au pôle développement de la direction d''un serveur.
- Une salle serveur dont les boutons changent de couleur, et une salle de contrôle dont les voyants suivent le niveau d''alerte (script écrit en partie avec un ami).',
'- **Travailler en équipe** : se répartir les tâches, suivre leur avancement et faire relire son travail avant de l''intégrer.
- **Gérer des droits d''accès** : une matrice « rôle et porte » fonctionne comme une liste de contrôle d''accès (ACL) sur un réseau.
- **Organiser les données** : 200 couleurs ou 55 rôles ne se gèrent pas au cas par cas ; il faut des tables claires que les scripts lisent.
- **Construire pour les joueurs** : une zone doit d''abord être lisible et facile à parcourir.

Ces notions (droits par rôle, contrôle côté serveur, travail à plusieurs sur un projet partagé) me servent directement en BTS CIEL, côté réseaux comme côté développement.',
'Développeur (builds et scripts) · Studio Opex', 'Depuis février 2026',
'Équipes et spawn terminés ; interface staff et portes en cours', NULL,
NULL, NULL, NULL, 'in_progress', '2026-02-01', 1, 0, 4);

-- Étude de cas de Cardverse (colonnes ajoutées après sa première rédaction).
UPDATE projects SET role = 'Projet personnel', outcome = 'Jeu terminé : collection, missions, saisons et boutique'
WHERE slug = 'cardverse';

-- -----------------------------------------------------------------------------
--  Liaisons projets <-> catégories
--  La jointure sur la section garantit qu'un projet de jeux n'est rangé que
--  dans des catégories de jeux (et inversement).
-- -----------------------------------------------------------------------------
INSERT INTO project_categories (project_id, category_id)
SELECT p.id, c.id
FROM projects p
JOIN categories c ON c.section = p.section
WHERE (p.slug = 'tardis'                AND c.slug IN ('roblox', 'sci-fi-temporel'))
   OR (p.slug = 'portail-du-tva'     AND c.slug IN ('roblox', 'sci-fi-temporel'))
   OR (p.slug = 'cardverse'             AND c.slug IN ('roblox', 'systemes-de-jeu'))
   OR (p.slug = 'os-fondationnaire'     AND c.slug IN ('roblox', 'systemes-de-jeu'))
   OR (p.slug = 'systeme-d-exploitation-aide-de-l-ia' AND c.slug IN ('systemes'))
   OR (p.slug = 'interface-ports-services-linux' AND c.slug IN ('tp-ctf', 'reseau', 'systemes'))
   OR (p.slug = 'capture-trames-tcpdump-wireshark' AND c.slug IN ('tp-ctf', 'reseau', 'cybersecurite'))
   OR (p.slug = 'forger-paquets-scapy' AND c.slug IN ('tp-ctf', 'reseau', 'cybersecurite'))
   OR (p.slug = 'git-github-premiers-pas' AND c.slug IN ('tp-ctf', 'systemes'))
   OR (p.slug = 'esp32-wokwi-temperature-led' AND c.slug IN ('tp-ctf', 'systemes'))
   OR (p.slug = 'compilation-cpp-linux' AND c.slug IN ('tp-ctf', 'systemes'))
   OR (p.slug = 'site-protege-01'       AND c.slug IN ('roblox', 'systemes-de-jeu'));

-- -----------------------------------------------------------------------------
--  Liaisons projets <-> tags
-- -----------------------------------------------------------------------------
INSERT INTO project_tags (project_id, tag_id)
SELECT p.id, t.id
FROM projects p
CROSS JOIN tags t
WHERE (p.slug = 'tardis'                AND t.slug IN ('lua', 'luau', 'roblox-studio', 'remoteevents', 'modulescripts', 'tweenservice', 'interface-ui'))
   OR (p.slug = 'portail-du-tva'     AND t.slug IN ('lua', 'luau', 'roblox-studio', 'remoteevents', 'tweenservice'))
   OR (p.slug = 'cardverse'             AND t.slug IN ('lua', 'luau', 'roblox-studio', 'datastore', 'remoteevents', 'modulescripts', 'interface-ui'))
   OR (p.slug = 'os-fondationnaire'     AND t.slug IN ('lua', 'roblox-studio', 'os'))
   OR (p.slug = 'systeme-d-exploitation-aide-de-l-ia' AND t.slug IN ('os'))
   OR (p.slug = 'interface-ports-services-linux' AND t.slug IN ('reseau', 'linux', 'nmap', 'netcat'))
   OR (p.slug = 'capture-trames-tcpdump-wireshark' AND t.slug IN ('reseau', 'linux', 'tcpdump', 'wireshark'))
   OR (p.slug = 'forger-paquets-scapy' AND t.slug IN ('reseau', 'python', 'scapy', 'windows'))
   OR (p.slug = 'git-github-premiers-pas' AND t.slug IN ('git', 'github', 'linux'))
   OR (p.slug = 'esp32-wokwi-temperature-led' AND t.slug IN ('esp32', 'wokwi', 'c-cpp'))
   OR (p.slug = 'compilation-cpp-linux' AND t.slug IN ('c-cpp', 'linux'))
   OR (p.slug = 'site-protege-01'       AND t.slug IN ('lua', 'luau', 'roblox-studio', 'interface-ui'));

-- -----------------------------------------------------------------------------
--  Images des projets (captures d'Alexandre, ré-encodées en WebP par
--  App\Core\ImageProcessor). Les fichiers sont versionnés dans
--  public_html/uploads/projects/. La plus petite position sert de couverture.
-- -----------------------------------------------------------------------------
INSERT INTO project_images (project_id, filename, thumb_filename, alt_text, width, height, position) VALUES
(1, '9080141af0921395dbb15ac53fb12a91.webp', '9080141af0921395dbb15ac53fb12a91-thumb.webp',
 'Salle de contrôle du TARDIS dans Roblox Studio : console centrale au rotor lumineux, plafond circulaire gravé et galeries tout autour.', 1259, 598, 0),
(1, '128fc97b5ef6cc7c3c57ef75508141b4.webp', '128fc97b5ef6cc7c3c57ef75508141b4-thumb.webp',
 'Extérieur du TARDIS : cabine de police bleue « Police Public Call Box » posée sur la carte.', 363, 431, 1),
(1, 'da3e3b88d00ca7494bbf36b31e32b1ae.webp', 'da3e3b88d00ca7494bbf36b31e32b1ae-thumb.webp',
 'TARDIS portes ouvertes : l''intérieur, bien plus grand que la cabine, est visible depuis l''extérieur.', 310, 370, 2),
(2, '3f089788eb3e710280ef279eb4d5d1bf.webp', '3f089788eb3e710280ef279eb4d5d1bf-thumb.webp',
 'Portail temporel du TVA : cadre lumineux blanc, jaune et orange entouré d''un halo, posé sur la carte.', 248, 299, 0),
(3, '1f79b5b34eace86077cd030b9e5ec1da.webp', '1f79b5b34eace86077cd030b9e5ec1da-thumb.webp',
 'Illustration de Cardverse : trois cartes de factions différentes en éventail, le classement de la saison et une barre d''expérience.', 1600, 900, 0),
(5, '8619459bbe648835b025cd18804cce77.webp', '8619459bbe648835b025cd18804cce77-thumb.webp',
 'Illustration : démarrage d''un système d''exploitation dans un terminal, architecture en couches jusqu''au noyau et bulle « assistant IA ».', 1600, 900, 0),
(6, 'a1018827d2caba4405088d25993c07ec.webp', 'a1018827d2caba4405088d25993c07ec-thumb.webp',
 'Schéma du lab : poste Linux en 100 Mb/s full duplex, ports ouverts trouvés par nmap et ss, test des ports 80 et 443 d''un serveur web avec netcat.', 1600, 900, 0),
(7, '89f64f90879c21f0f275a0d0a0d514e9.webp', '89f64f90879c21f0f275a0d0a0d514e9-thumb.webp',
 'Schéma du lab : le poste capture avec tcpdump les échanges ICMP, DNS et HTTP qui passent par la passerelle, et le handshake TCP SYN, SYN-ACK, ACK.', 1600, 900, 0),
(8, 'cb3167b4605e9a91614485ee63eb047e.webp', 'cb3167b4605e9a91614485ee63eb047e-thumb.webp',
 'Schéma du lab : un poste Windows avec Scapy envoie des paquets ICMP et une requête DNS construite couche par couche (IP, UDP, DNS).', 1600, 900, 0),
(9, '901f6162d0b3f2cf3022de22956b6c37.webp', '901f6162d0b3f2cf3022de22956b6c37-thumb.webp',
 'Schéma du lab : répertoire de travail, index, dépôt local avec le tag 1.0, puis GitHub, reliés par git add, git commit, git push et git clone.', 1600, 900, 0),
(10, '40027b9a1da3522620a256f3cc72a0b5.webp', '40027b9a1da3522620a256f3cc72a0b5-thumb.webp',
 'Schéma du lab : ESP32 relié à un capteur de température NTC, à une LED rouge d''alerte et à une LED RGB qui change de couleur selon la température.', 1600, 900, 0),
(11, 'b301da4a432f9e91057655095e68fd47.webp', 'b301da4a432f9e91057655095e68fd47-thumb.webp',
 'Schéma du lab : fichier source C++, fichier objet puis exécutable produits par g++, avec l''édition de liens vers libstdc++ et libc.', 1600, 900, 0),
(12, '5833c62fbd2a6a124b2c49bfb0f6be99.webp', '5833c62fbd2a6a124b2c49bfb0f6be99-thumb.webp',
 'Schéma de Site Protégé-01 : le joueur rejoint une équipe, reçoit une carte d''accès selon son rôle, le serveur ouvre ou refuse la porte ; zones construites et interface staff.', 1600, 900, 0);

-- -----------------------------------------------------------------------------
--  Parcours (timeline). Affichage par date de début décroissante, puis position.
-- -----------------------------------------------------------------------------
INSERT INTO timeline_entries (id, type, title, organization, location, start_date, end_date,
                              date_precision, description, is_published, position) VALUES
(1, 'education', 'BTS CIEL option IR', 'Campus St Jean-Baptiste de La Salle', 'Avignon',
 '2025-09-01', NULL, 'year',
'BTS Cybersécurité, Informatique et réseaux, Électronique, option **Informatique et Réseaux**, en 1re année.

### Au programme
- réseaux : adressage IPv4 et IPv6, commutation, routage, analyse de trames ;
- cybersécurité : sécurisation des postes et des services, analyse de captures ;
- administration de systèmes Linux et Windows en ligne de commande ;
- programmation (C++, Python), gestion de versions avec Git et GitHub ;
- électronique et objets connectés (microcontrôleurs ESP32, simulation Wokwi).

Mes travaux pratiques sont détaillés dans les [labs](/projets/techniques?categorie=tp-ctf).',
 1, 0),
(8, 'internship', 'Stage de BTS : service informatique', 'Ensemble scolaire St Jean-Baptiste de La Salle', 'Avignon',
 '2026-05-18', '2026-06-26', 'month',
'Stage de 6 semaines de 1re année de BTS CIEL, au service informatique de l''établissement, encadré par le responsable informatique.

### Missions prévues par la convention
- dépannage et installation de matériels informatiques et réseaux ;
- **projet de portail captif** : une page d''authentification avant l''accès au réseau Wi-Fi.',
 1, 0),
(7, 'internship', 'Stage : renouvellement et déploiement de postes', 'Cité scolaire Frédéric Mistral · intendance', 'Avignon',
 '2025-02-24', '2025-03-14', 'month',
'Stage de terminale Bac Pro (3 semaines, 35 h par semaine) au service d''intendance et d''administration de la cité scolaire, en lien avec l''équipe informatique.

### Renouvellement des postes
- préparation des nouveaux mini-PC à SSD fournis par la Région et le Département ;
- clé d''installation créée avec **Rufus**, réglage du BIOS ;
- installation propre de **Windows 10** avec gestion des partitions, installation des pilotes, point de restauration.

### Logiciels et déploiement
- installation de Microsoft Office, LibreOffice, Chrome, **Filius** et **VS Code** ;
- déploiement des postes dans les salles et ajout des imprimantes.

### Suivi du stage
- création d''une application **AppSheet** pour rédiger le rapport de chaque journée.',
 1, 0),
(5, 'internship', 'Stages au service informatique', 'Ensemble scolaire St Jean-Baptiste de La Salle', 'Avignon',
 '2024-01-29', '2024-11-20', 'month',
'Deux stages de Bac Pro au service informatique de l''établissement, encadrés par le responsable informatique et réseaux : du 29 janvier au 23 février 2024 (1re), puis en novembre 2024 (terminale).

### Matériel et postes
- remplacement d''imprimantes dans deux salles de cours ;
- remplacement d''un PC du CDI, avec un adaptateur VGA vers DVI ;
- mises à jour des postes de trois salles informatiques ;
- installation de logiciels adaptés pour des élèves accompagnés (PAP).

### Réseau
- réorganisation des câbles réseau et de la borne Wi-Fi ;
- relevé des adresses IP et MAC, étiquetage des postes ;
- création d''une machine virtuelle pour la gestion de la sonnerie ;
- en observation : machine virtuelle pour les terminales STI2D avec un serveur **DHCP** (étendue 192.168.5.20 à 192.168.5.99).',
 1, 0),
(6, 'internship', 'Stage avec l''équipe informatique', 'Cité scolaire Frédéric Mistral', 'Avignon',
 '2024-05-13', '2024-05-31', 'month',
'Stage de 1re Bac Pro (3 semaines) avec l''équipe informatique de la cité scolaire (collège et lycée), aux côtés d''un technicien informatique et téléphonie.

### Postes et logiciels
- installation de **Filius**, un simulateur de réseau, dans trois salles de technologie du collège et dans des salles du lycée ;
- installation de **VS Code** sur le serveur principal et création des raccourcis sur les postes ;
- diagnostic des postes de physique-chimie injoignables sur le réseau ;
- préparation de deux postes pour une épreuve d''examen ;
- inventaire des postes des salles.

### Événement et découverte
- salon des métiers du 15 mai : tableau des intervenants, badges, stands, réglage d''une table de mixage pour la radio et le podcast ;
- visite de la salle serveurs avec un administrateur informatique de la Région.',
 1, 0),
(2, 'internship', 'Stage en maintenance informatique', 'Ensemble scolaire St Jean-Baptiste de La Salle · service technique et sécurité', 'Avignon',
 '2023-06-05', '2023-06-23', 'month',
'Stage de 2de Bac Pro. La première semaine, j''étais chez S.M.I.R., une micro-entreprise de maintenance et de vente informatique à Paris (démontage d''ordinateurs portables, fiche de présentation pour les clients). J''ai poursuivi au service technique et sécurité de La Salle, qui gère le parc informatique de ses trois sites à Avignon.

- **Réseau** : remplacement de câbles existants et fabrication de 5 câbles réseau complets, de la prise murale jusqu''aux 4 ordinateurs du foyer et à l''imprimante ; connexion des appareils aux bornes Wi-Fi de l''établissement.
- **Réinstallation de postes** : enregistrement des ordinateurs dans le logiciel de déploiement **FOG**, réinstallation à partir d''une image de sauvegarde, puis réintégration des postes au domaine.
- **Matériel** : remplacement de souris défectueuses, changement des cartouches d''encre d''une imprimante, pose de coques de protection sur des iPad et connexion de ces tablettes au Wi-Fi.
- **Dépannage** des ordinateurs du foyer et **mise à jour des logiciels**.',
 1, 0),
(4, 'internship', 'Stage au service informatique d''un laboratoire', 'CNRS · Laboratoire de Neurosciences Cognitives (LNC, UMR 7291)', 'Marseille',
 '2023-02-27', '2023-03-17', 'month',
'Stage de 2de Bac Pro au service informatique **DI2S2C** (Développement informatique et infrastructure système pour les sciences du cerveau) du laboratoire, unité mixte du CNRS et d''Aix-Marseille Université, sur le campus Saint-Charles.

### En autonomie
- traitement de demandes d''intervention avec l''outil de tickets de l''université ;
- recâblage d''un écran ;
- installation et calibrage d''une imprimante partagée entre deux postes ;
- vérification et mise à jour des logiciels.

### En observation
- devis d''un ordinateur portable avec un budget de 1 500 € : analyse du besoin, choix des composants, chiffrage ;
- projet de recherche en électroencéphalographie (EEG) : un programme **MATLAB** déclenche l''acquisition des signaux.

J''y ai découvert l''informatique au service de la recherche.',
 1, 0),
(3, 'education', 'Bac Pro SN option RISC', 'Campus St Jean-Baptiste de La Salle', 'Avignon',
 '2022-09-01', '2025-07-04', 'year',
'Baccalauréat professionnel Systèmes Numériques, option Réseaux Informatiques et Systèmes Communicants (RISC). **Diplôme obtenu.**

Formation centrée sur l''installation, la mise en service et la maintenance des équipements informatiques et réseaux, avec **6 périodes de formation en milieu professionnel** : 1 au CNRS à Marseille, 3 à La Salle Avignon et 2 à la Cité scolaire Frédéric Mistral.',
 1, 0),
(9, 'other', 'Stage d''observation de 3e', 'ARTELIA Industrie', 'Martigues',
 '2020-12-14', '2020-12-18', 'month',
'Découverte d''un bureau d''études en ingénierie :
- conception sur ordinateur : modélisation d''un appartement, schéma d''installation électrique ;
- maquettes 3D avec **AutoCAD** ;
- rédaction d''une fiche technique de sécurité.',
 1, 0);

-- -----------------------------------------------------------------------------
--  Compétences : thèmes > sous-catégories > compétences.
--  Niveaux CONFIRMÉS par Alexandre (novembre 2026).
--  Échelle : 1 Notions · 2 Bases · 3 Intermédiaire · 4 Avancé · 5 Maîtrise.
--  Langues : correspondance CECRL indicative A1 = 1, A2 = 2, B1 = 3, B2 = 4,
--  C1/C2 = 5 ; le libellé (level_label) remplace le libellé standard.
--  level NULL : compétence sans barre de niveau (savoir-être, autres atouts).
-- -----------------------------------------------------------------------------
INSERT INTO skill_themes (id, name, slug, icon, position) VALUES
(1, 'Informatique & réseaux', 'informatique-reseaux', 'network', 1),
(2, 'Développement',          'developpement',        'code',    2),
(3, 'Électronique',           'electronique',         'chip',    3),
(4, 'Langues',                'langues',              'globe',   4),
(5, 'Savoir-être',            'savoir-etre',          'user',    5),
(6, 'Autres atouts',          'autres-atouts',        'star',    6);

-- Les identifiants 1 à 5 sont ceux des anciennes catégories (liens conservés).
INSERT INTO skill_categories (id, theme_id, name, slug, icon, position) VALUES
-- 1. Informatique & réseaux
( 1, 1, 'Réseau',          'reseau',          'network',  1),
( 2, 1, 'Systèmes',        'systemes',        'server',   2),
( 4, 1, 'Cybersécurité',   'cybersecurite',   'shield',   3),
( 5, 1, 'Outils',          'outils',          'tools',    4),
-- 2. Développement
( 3, 2, 'Scripting / Lua', 'scripting-lua',   'code',     1),
( 6, 2, 'Scripting / Web', 'scripting-web',   'code',     2),
( 7, 2, 'Autres langages', 'autres-langages', 'terminal', 3),
-- 3 à 6. Thèmes à une seule sous-catégorie (même nom : le titre n'est pas répété)
( 8, 3, 'Électronique',    'electronique',    'chip',     1),
( 9, 4, 'Langues',         'langues',         'globe',    1),
(10, 5, 'Savoir-être',     'savoir-etre',     'user',     1),
(11, 6, 'Autres atouts',   'autres-atouts',   'star',     1);

INSERT INTO skills (id, category_id, name, level, level_label, description, position) VALUES
-- Réseau
( 1,  1, 'Adressage IPv4 et sous-réseaux',    2, NULL, 'Plans d''adressage, masques et passerelles, calcul de sous-réseaux.', 1),
( 2,  1, 'Câblage et brassage',               3, NULL, 'Réalisation et test de câbles RJ45, brassage en baie.', 2),
( 3,  1, 'Commutation et VLAN',               2, NULL, 'Configuration de base de commutateurs et de VLAN en travaux pratiques.', 3),
( 4,  1, 'Routage',                           2, NULL, 'Routes statiques et premières notions de routage dynamique.', 4),
( 5,  1, 'Services réseau (DHCP, DNS)',       2, NULL, 'Rôle de ces services et mise en place simple en travaux pratiques.', 5),
-- Systèmes
( 6,  2, 'Maintenance matériel',              4, NULL, 'Diagnostic, remplacement de composants et remise en service de postes, pratiqués en 6 stages.', 1),
( 7,  2, 'Windows (poste de travail)',        3, NULL, 'Installation, configuration, pilotes et dépannage courant.', 2),
( 8,  2, 'Windows Server / Active Directory', 2, NULL, 'Notions d''Active Directory : comptes, groupes et partages.', 3),
( 9,  2, 'Linux',                             3, NULL, 'Ligne de commande, gestion des fichiers, des droits et des paquets.', 4),
(10,  2, 'Virtualisation',                    3, NULL, 'Création et utilisation de machines virtuelles pour les travaux pratiques.', 5),
-- Cybersécurité
(15,  4, 'Hygiène informatique',              3, NULL, 'Mots de passe, mises à jour et sauvegardes : bonnes pratiques appliquées en stage.', 1),
(16,  4, 'Validation côté serveur',           2, NULL, 'Contrôle des requêtes des joueurs et lutte contre la triche dans mes jeux Roblox.', 2),
(17,  4, 'Menaces et attaques courantes',     1, NULL, 'Premières notions : hameçonnage, logiciels malveillants et attaques réseau, pour mieux s''en protéger.', 3),
(18,  4, 'Sécurisation d''un poste',          1, NULL, 'Premières notions : comptes utilisateurs, pare-feu, mises à jour et antivirus.', 4),
-- Outils
(19,  5, 'Cisco Packet Tracer',               2, NULL, 'Simulation et test de réseaux pour les travaux pratiques.', 1),
(20,  5, 'Wireshark',                         2, NULL, 'Capture et lecture de trames pour observer les échanges réseau.', 2),
(21,  5, 'Outils de diagnostic matériel',     3, NULL, 'Tests de mémoire, de disque et d''alimentation en maintenance.', 3),
(22,  5, 'Git',                               3, NULL, 'Suivi des versions d''un projet : commits, historique, dépôt distant.', 4),
(23,  5, 'GitHub',                            3, NULL, 'Hébergement de dépôts en ligne : envoi du code, historique des modifications et partage.', 5),
-- Scripting / Lua
(11,  3, 'Lua / Luau',                        4, NULL, 'Langage principal de mes jeux : tables, modules, programmation événementielle.', 1),
(12,  3, 'Roblox Studio',                     4, NULL, 'Scripts serveur et client, RemoteEvents, DataStore, interfaces et animations.', 2),
(13,  3, 'Architecture client / serveur',     3, NULL, 'Séparation des rôles et validation côté serveur dans mes jeux.', 3),
-- Scripting / Web
(24,  6, 'HTML',                              3, NULL, 'Structure d''une page : titres, listes, liens, images, formulaires et balises sémantiques.', 1),
(25,  6, 'CSS',                               3, NULL, 'Mise en forme et mise en page : couleurs, typographie, flexbox, grilles et adaptation au mobile.', 2),
(26,  6, 'JavaScript',                        2, NULL, 'Bases du langage : variables, fonctions, événements et modification de la page.', 3),
(27,  6, 'PHP',                               2, NULL, 'Bases côté serveur : pages dynamiques et traitement de formulaires.', 4),
(28,  6, 'SQL et bases de données (MySQL)',   2, NULL, 'Tables et relations, requêtes simples pour lire, ajouter et modifier des données.', 5),
-- Autres langages
(14,  7, 'Python',                            2, NULL, 'Bases : variables, conditions, boucles et fonctions, petits scripts.', 1),
(29,  7, 'C / C++',                           2, NULL, 'Bases : variables, conditions, boucles, fonctions et compilation de petits programmes.', 2),
(30,  7, 'Bash / ligne de commande',          2, NULL, 'Commandes courantes du terminal et petits scripts pour enchaîner des tâches simples.', 3),
(31,  7, 'Java',                              2, NULL, 'Bases : syntaxe, classes et objets, petits programmes.', 4),
-- Électronique
(32,  8, 'Mesures (multimètre, oscilloscope)', 1, NULL, 'Premières notions : mesure de tensions et de courants, observation d''un signal.', 1),
(33,  8, 'Microcontrôleurs (Arduino, ESP32…)', 2, NULL, 'Bases de la programmation d''une carte : entrées, sorties, capteurs et actionneurs simples.', 2),
(34,  8, 'Soudure',                           2, NULL, 'Bases de la soudure à l''étain de composants sur une carte électronique.', 3),
-- Langues (libellé CECRL à la place du libellé standard)
(35,  9, 'Français',                          5, 'Langue maternelle', NULL, 1),
(36,  9, 'Anglais',                           2, 'A2',                NULL, 2),
(37,  9, 'Espagnol',                          1, 'A1',                NULL, 3),
-- Savoir-être (sans niveau : la description donne un exemple concret)
(38, 10, 'Travail en équipe',                 NULL, NULL, 'J''ai mené des projets de création de jeux à plusieurs.', 1),
(39, 10, 'Autonomie',                         NULL, NULL, NULL, 2),
(40, 10, 'Relation avec les utilisateurs',    NULL, NULL, 'En stage, j''ai accueilli et aidé les utilisateurs, pour des problèmes du quotidien comme pour des problèmes plus complexes.', 3),
(41, 10, 'Rigueur et organisation',           NULL, NULL, 'Je trie et je respecte un ordre et une méthode de travail.', 4),
(42, 10, 'Curiosité et autoformation',        NULL, NULL, 'J''ai toujours envie de découvrir les nouvelles technologies.', 5),
-- Autres atouts (sans niveau)
(43, 11, 'Formation BIA (brevet d''initiation aéronautique)', NULL, NULL, 'Formation suivie, sans passage du diplôme.', 1);

-- -----------------------------------------------------------------------------
--  Centres d'intérêt (page À propos)
-- -----------------------------------------------------------------------------
INSERT INTO interests (id, label, description, icon, position) VALUES
(1, 'VTT',                              'Sorties en pleine nature : endurance, persévérance et goût de l''effort.', 'bike', 1),
(2, 'Développement de jeux sur Roblox', 'Créer des jeux complets en Lua, des mécaniques jusqu''à l''interface.', 'gamepad', 2),
(3, 'Réseaux et cybersécurité',         'Comprendre comment les machines communiquent et comment les protéger.', 'shield', 3),
(4, 'Systèmes d''exploitation',         'Découvrir le fonctionnement d''un ordinateur au plus bas niveau, jusqu''à créer mon propre OS.', 'terminal', 4);
