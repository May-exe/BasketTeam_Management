-- ============================================================
--  Gestion d'une équipe de basket — script de création (LDD)
--  Compatible MySQL 8.0.16+ / MariaDB 10.2+
--  À exécuter dans la base de données que tu as créée
--  (sur un hébergeur gratuit, la base existe déjà : ne pas faire CREATE DATABASE)
-- ============================================================

SET NAMES utf8mb4;

-- Suppression dans l'ordre inverse des dépendances (permet de relancer le script)
DROP TABLE IF EXISTS participer;
DROP TABLE IF EXISTS commentaire;
DROP TABLE IF EXISTS rencontre;
DROP TABLE IF EXISTS joueur;
DROP TABLE IF EXISTS entraineur;

-- ------------------------------------------------------------
--  JOUEUR
-- ------------------------------------------------------------
CREATE TABLE joueur (
    num_licence    VARCHAR(50)  NOT NULL,
    nom            VARCHAR(50)  NOT NULL,
    prenom         VARCHAR(50)  NOT NULL,
    date_naissance DATE         NOT NULL,
    statut         ENUM('Actif', 'Blessé', 'Suspendu', 'Absent') NOT NULL DEFAULT 'Actif',
    taille         INT          NOT NULL,   -- en cm
    poids          DECIMAL(4,1) NOT NULL,   -- en kg
    PRIMARY KEY (num_licence),
    CONSTRAINT ck_joueur_taille CHECK (taille BETWEEN 100 AND 260),
    CONSTRAINT ck_joueur_poids  CHECK (poids  BETWEEN 30  AND 250)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;

-- ------------------------------------------------------------
--  RENCONTRE
--  L'état du match (à préparer / préparé / joué) n'est pas stocké :
--  il se déduit de date_heure, des scores et de la table participer.
-- ------------------------------------------------------------
CREATE TABLE rencontre (
    id_rencontre    INT         NOT NULL AUTO_INCREMENT,
    date_heure      DATETIME    NOT NULL,
    adversaire      VARCHAR(50) NOT NULL,
    domicile        BOOLEAN     NOT NULL,   -- 1 = domicile, 0 = extérieur
    points_equipe   INT         NULL,       -- NULL tant que le match n'est pas joué
    points_adverses INT         NULL,
    PRIMARY KEY (id_rencontre),
    -- les deux scores sont saisis ensemble, ou pas du tout
    CONSTRAINT ck_rencontre_scores_ensemble
        CHECK ((points_equipe IS NULL) = (points_adverses IS NULL)),
    CONSTRAINT ck_rencontre_scores_positifs
        CHECK (points_equipe >= 0 AND points_adverses >= 0),
    -- au basket, l'égalité est refusée (la stat « nuls » reste donc à 0)
    CONSTRAINT ck_rencontre_pas_egalite
        CHECK (points_equipe <> points_adverses)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;

-- ------------------------------------------------------------
--  COMMENTAIRE
--  Si un joueur est supprimé, ses commentaires le sont aussi.
-- ------------------------------------------------------------
CREATE TABLE commentaire (
    id_commentaire   INT          NOT NULL AUTO_INCREMENT,
    date_commentaire DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    texte            VARCHAR(500) NOT NULL,
    num_licence      VARCHAR(50)  NOT NULL,
    PRIMARY KEY (id_commentaire),
    CONSTRAINT fk_commentaire_joueur
        FOREIGN KEY (num_licence) REFERENCES joueur (num_licence)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;

-- ------------------------------------------------------------
--  ENTRAINEUR (authentification)
--  mot_de_passe contient un hachage (password_hash en PHP), jamais le mot de passe en clair.
-- ------------------------------------------------------------
CREATE TABLE entraineur (
    id_entraineur VARCHAR(50)  NOT NULL,    -- identifiant de connexion
    mot_de_passe  VARCHAR(255) NOT NULL,
    PRIMARY KEY (id_entraineur)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;

-- ------------------------------------------------------------
--  PARTICIPER (feuille de match + évaluation)
--  - un joueur ne figure qu'une fois par match (clé primaire composée)
--  - un joueur ayant participé à un match ne peut pas être supprimé (RESTRICT)
--  - si on supprime un match, sa feuille est supprimée (CASCADE)
--  - note : 1 à 5 par pas de 0,5, vide tant que le match n'est pas noté
-- ------------------------------------------------------------
CREATE TABLE participer (
    num_licence  VARCHAR(50)  NOT NULL,
    id_rencontre INT          NOT NULL,
    titulaire    BOOLEAN      NOT NULL,     -- 1 = titulaire, 0 = remplaçant
    poste        ENUM('Meneur', 'Arrière', 'Ailier', 'Ailier fort', 'Pivot') NOT NULL,
    note         DECIMAL(2,1) NULL,
    -- colonne technique : vaut le poste pour un titulaire, NULL pour un remplaçant.
    -- Elle permet d'interdire deux titulaires au même poste dans un match.
    poste_titulaire ENUM('Meneur', 'Arrière', 'Ailier', 'Ailier fort', 'Pivot')
       GENERATED ALWAYS AS (IF(titulaire, poste, NULL)) VIRTUAL,
    PRIMARY KEY (num_licence, id_rencontre),
    CONSTRAINT uq_un_titulaire_par_poste UNIQUE (id_rencontre, poste_titulaire),
    CONSTRAINT ck_participer_note
        CHECK (note IS NULL OR (note BETWEEN 1 AND 5 AND MOD(note * 2, 1) = 0)),
    CONSTRAINT fk_participer_joueur
        FOREIGN KEY (num_licence) REFERENCES joueur (num_licence)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_participer_rencontre
        FOREIGN KEY (id_rencontre) REFERENCES rencontre (id_rencontre)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;
