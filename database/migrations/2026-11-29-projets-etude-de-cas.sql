-- =============================================================================
--  Migration : fiches projet en « étude de cas » (rôle, durée, résultat, code)
-- =============================================================================
--  Pour un site déjà installé avec une version antérieure de database.sql
--  (phpMyAdmin > onglet SQL, ou Importer). Inutile après une installation
--  neuve : database.sql contient déjà les colonnes. Peut être relancée sans
--  risque (chaque colonne n'est ajoutée que si elle manque).
--
--  Effet : quatre champs facultatifs dans Administration > Projets, affichés en
--  tête des fiches projet (thème « v3 »). Aucune donnée n'est modifiée.
--  Compatible MySQL 8 et MariaDB 10.4+.
-- =============================================================================

SET @pf_has := (
    SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'projects' AND COLUMN_NAME = 'role'
);
SET @pf_sql := IF(@pf_has = 0,
    'ALTER TABLE projects ADD COLUMN role VARCHAR(120) NULL COMMENT ''Étude de cas : rôle (ex. Seul développeur, TP en binôme)'' AFTER learnings',
    'DO 0');
PREPARE pf_stmt FROM @pf_sql;
EXECUTE pf_stmt;
DEALLOCATE PREPARE pf_stmt;

SET @pf_has := (
    SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'projects' AND COLUMN_NAME = 'duration'
);
SET @pf_sql := IF(@pf_has = 0,
    'ALTER TABLE projects ADD COLUMN duration VARCHAR(60) NULL COMMENT ''Étude de cas : durée (ex. 3 mois, 1 séance)'' AFTER role',
    'DO 0');
PREPARE pf_stmt FROM @pf_sql;
EXECUTE pf_stmt;
DEALLOCATE PREPARE pf_stmt;

SET @pf_has := (
    SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'projects' AND COLUMN_NAME = 'outcome'
);
SET @pf_sql := IF(@pf_has = 0,
    'ALTER TABLE projects ADD COLUMN outcome VARCHAR(200) NULL COMMENT ''Étude de cas : résultat, chiffré si possible'' AFTER duration',
    'DO 0');
PREPARE pf_stmt FROM @pf_sql;
EXECUTE pf_stmt;
DEALLOCATE PREPARE pf_stmt;

SET @pf_has := (
    SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'projects' AND COLUMN_NAME = 'repo_url'
);
SET @pf_sql := IF(@pf_has = 0,
    'ALTER TABLE projects ADD COLUMN repo_url VARCHAR(255) NULL COMMENT ''Code source (https), ex. dépôt GitHub'' AFTER outcome',
    'DO 0');
PREPARE pf_stmt FROM @pf_sql;
EXECUTE pf_stmt;
DEALLOCATE PREPARE pf_stmt;
