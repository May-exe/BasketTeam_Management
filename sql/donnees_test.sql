-- ============================================================
--  Jeu de données de test — à exécuter APRÈS creation_bdd.sql
--  Compte de test : identifiant « coach », mot de passe « basket2026 »
--  (à changer avant de rendre le projet)
-- ============================================================

SET NAMES utf8mb4;

-- ------------------------------------------------------------
--  Entraîneur (mot de passe haché avec bcrypt, compatible password_verify de PHP)
-- ------------------------------------------------------------
INSERT INTO entraineur (id_entraineur, mot_de_passe) VALUES
('coach', '$2y$10$VbfW/OaSMm8oICk2tVMUoOs.EdNzterde6nofZR/3EftZBciOCOUO');

-- ------------------------------------------------------------
--  Joueurs (noms fictifs)
-- ------------------------------------------------------------
INSERT INTO joueur (num_licence, nom, prenom, date_naissance, statut, taille, poids) VALUES
('BB001', 'Martin',  'Lucas',  '2001-03-14', 'Actif',    188,  81.5),
('BB002', 'Durand',  'Hugo',   '2000-07-02', 'Actif',    192,  86.0),
('BB003', 'Bernard', 'Enzo',   '1999-11-21', 'Actif',    198,  92.4),
('BB004', 'Petit',   'Nathan', '2002-01-09', 'Actif',    203,  99.8),
('BB005', 'Robert',  'Tom',    '1998-05-30', 'Actif',    207, 105.3),
('BB006', 'Richard', 'Maxime', '2001-09-17', 'Actif',    185,  78.0),
('BB007', 'Moreau',  'Léo',    '2003-02-25', 'Actif',    195,  88.6),
('BB008', 'Simon',   'Adam',   '2000-12-05', 'Blessé',   200,  94.1),
('BB009', 'Laurent', 'Noah',   '2002-06-18', 'Suspendu', 190,  84.2),
('BB010', 'Garcia',  'Ilan',   '1999-08-08', 'Absent',   201,  97.0);

-- ------------------------------------------------------------
--  Rencontres : 3 jouées (2 victoires, 1 défaite), 2 à venir
-- ------------------------------------------------------------
INSERT INTO rencontre (id_rencontre, date_heure, adversaire, domicile, points_equipe, points_adverses) VALUES
(1, '2026-11-14 20:00:00', 'BC Toulouse',  1, 78, 71),
(2, '2026-11-28 18:30:00', 'Albi Basket',  0, 65, 72),
(3, '2026-12-12 20:00:00', 'Montauban BB', 1, 84, 80),
(4, '2027-01-16 20:00:00', 'Pau Basket',   0, NULL, NULL),   -- à préparer (pas de feuille)
(5, '2027-01-23 20:30:00', 'Tarbes Hoops', 1, NULL, NULL);   -- préparé (feuille saisie, pas de notes)

-- ------------------------------------------------------------
--  Feuilles de match et évaluations
--  (num_licence, id_rencontre, titulaire, poste, note)
-- ------------------------------------------------------------
INSERT INTO participer (num_licence, id_rencontre, titulaire, poste, note) VALUES
-- Match 1 : victoire
('BB001', 1, 1, 'Meneur',      4.0),
('BB002', 1, 1, 'Arrière',     3.5),
('BB003', 1, 1, 'Ailier',      4.5),
('BB004', 1, 1, 'Ailier fort', 3.0),
('BB005', 1, 1, 'Pivot',       4.0),
('BB006', 1, 0, 'Meneur',      3.5),
('BB007', 1, 0, 'Ailier',      3.0),
('BB008', 1, 0, 'Pivot',       2.5),
-- Match 2 : défaite
('BB006', 2, 1, 'Meneur',      3.5),
('BB002', 2, 1, 'Arrière',     2.5),
('BB003', 2, 1, 'Ailier',      3.5),
('BB004', 2, 1, 'Ailier fort', 4.0),
('BB005', 2, 1, 'Pivot',       3.0),
('BB001', 2, 0, 'Meneur',      2.5),
('BB007', 2, 0, 'Ailier',      3.0),
-- Match 3 : victoire
('BB001', 3, 1, 'Meneur',      4.5),
('BB002', 3, 1, 'Arrière',     4.0),
('BB007', 3, 1, 'Ailier',      3.5),
('BB004', 3, 1, 'Ailier fort', 4.0),
('BB005', 3, 1, 'Pivot',       4.5),
('BB003', 3, 0, 'Ailier',      4.0),
('BB006', 3, 0, 'Meneur',      3.0),
('BB009', 3, 0, 'Arrière',     3.5),
-- Match 5 : feuille préparée, pas encore de notes
('BB001', 5, 1, 'Meneur',      NULL),
('BB002', 5, 1, 'Arrière',     NULL),
('BB003', 5, 1, 'Ailier',      NULL),
('BB004', 5, 1, 'Ailier fort', NULL),
('BB005', 5, 1, 'Pivot',       NULL),
('BB006', 5, 0, 'Meneur',      NULL),
('BB007', 5, 0, 'Ailier',      NULL);

-- ------------------------------------------------------------
--  Commentaires de l'entraîneur
-- ------------------------------------------------------------
INSERT INTO commentaire (date_commentaire, texte, num_licence) VALUES
('2026-11-15 09:10:00', 'Très bon match, excellent à la distribution.',     'BB001'),
('2026-11-29 10:00:00', 'Manque de réussite aux tirs à 3 points.',          'BB002'),
('2026-12-13 11:30:00', 'A bien défendu en fin de match.',                  'BB007'),
('2026-12-13 11:35:00', 'Doit progresser sur les rebonds.',                 'BB004'),
('2026-12-14 08:45:00', 'Suspendu suite à une faute technique.',            'BB009');
