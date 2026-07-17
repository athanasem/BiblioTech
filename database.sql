DROP DATABASE IF EXISTS bibliotheque_db;
CREATE DATABASE bibliotheque_db;
USE bibliotheque_db;

CREATE TABLE utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE auteurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE membres (
    id INT AUTO_INCREMENT PRIMARY KEY,
    matricule VARCHAR(20) NOT NULL UNIQUE,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    statut ENUM('Actif', 'Inactif') DEFAULT 'Actif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE livres (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(255) NOT NULL,
    auteur_id INT NOT NULL,
    cat_id INT NOT NULL,
    statut ENUM('disponible', 'emprunté') DEFAULT 'disponible',
    FOREIGN KEY (auteur_id) REFERENCES auteurs(id) ON DELETE RESTRICT,
    FOREIGN KEY (cat_id) REFERENCES categories(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE emprunts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    livre_id INT NOT NULL,
    membre_id INT NOT NULL,
    date_emprunt DATE NOT NULL,
    date_retour DATE NOT NULL,
    statut ENUM('en_cours', 'rendu', 'en_retard') DEFAULT 'en_cours',
    FOREIGN KEY (livre_id) REFERENCES livres(id) ON DELETE RESTRICT,
    FOREIGN KEY (membre_id) REFERENCES membres(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE retours (
    id INT AUTO_INCREMENT PRIMARY KEY,
    emprunt_id INT NOT NULL,
    date_retour_effective DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (emprunt_id) REFERENCES emprunts(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE rapports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(255) NOT NULL,
    contenu TEXT,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- DONNÉES DE DÉMONSTRATION ENRICHIES
-- =============================================

-- 15 Auteurs (classiques + contemporains + africains)
INSERT INTO auteurs (nom, prenom) VALUES 
('Camus', 'Albert'), 
('Hugo', 'Victor'), 
('Stora', 'Benjamin'),
('Molière', 'Jean-Baptiste'),
('Zola', 'Émile'),
('Kourouma', 'Ahmadou'),
('Beti', 'Mongo'),
('Sembène', 'Ousmane'),
('Diop', 'Boubacar Boris'),
('Dadié', 'Bernard'),
('Mabanckou', 'Alain'),
('Adichie', 'Chimamanda Ngozi'),
('Achebe', 'Chinua'),
('Baldwin', 'James'),
('Morrison', 'Toni');

-- 8 Catégories
INSERT INTO categories (nom) VALUES 
('Fiction'), 
('Philosophie'), 
('Histoire'),
('Théâtre'),
('Science'),
('Littérature Africaine'),
('Poésie'),
('Essai');

-- 20 Membres (avec des noms diversifiés)
INSERT INTO membres (matricule, nom, prenom, email, statut) VALUES 
('MBR-2024-001', 'Benali', 'Karim', 'karim.benali@email.com', 'Actif'),
('MBR-2024-002', 'Hadj', 'Fatima', 'fatima.hadj@email.com', 'Actif'),
('MBR-2024-003', 'Diallo', 'Amadou', 'amadou.diallo@email.com', 'Actif'),
('MBR-2024-004', 'Traoré', 'Awa', 'awa.traore@email.com', 'Actif'),
('MBR-2024-005', 'Ouédraogo', 'Ibrahim', 'ibrahim.ouedraogo@email.com', 'Actif'),
('MBR-2024-006', 'Kaboré', 'Aminata', 'aminata.kabore@email.com', 'Actif'),
('MBR-2024-007', 'Sanou', 'Salif', 'salif.sanou@email.com', 'Actif'),
('MBR-2024-008', 'Compaoré', 'Marie', 'marie.compaore@email.com', 'Actif'),
('MBR-2024-009', 'Zongo', 'Paul', 'paul.zongo@email.com', 'Actif'),
('MBR-2024-010', 'Somé', 'Clarisse', 'clarisse.some@email.com', 'Actif'),
('MBR-2024-011', 'Bance', 'Moussa', 'moussa.bance@email.com', 'Actif'),
('MBR-2024-012', 'Yaméogo', 'Bernadette', 'bernadette.yameogo@email.com', 'Actif'),
('MBR-2024-013', 'Nikiema', 'Alassane', 'alassane.nikiema@email.com', 'Actif'),
('MBR-2024-014', 'Sawadogo', 'Fati', 'fati.sawadogo@email.com', 'Actif'),
('MBR-2024-015', 'Tapsoba', 'Boukary', 'boukary.tapsoba@email.com', 'Actif'),
('MBR-2024-016', 'Konaté', 'Aïcha', 'aicha.konate@email.com', 'Actif'),
('MBR-2024-017', 'Ilboudo', 'Emmanuel', 'emmanuel.ilboudo@email.com', 'Inactif'),
('MBR-2024-018', 'Ky', 'Céline', 'celine.ky@email.com', 'Actif'),
('MBR-2024-019', 'Dabo', 'Mahamadi', 'mahamadi.dabo@email.com', 'Actif'),
('MBR-2024-020', 'Nabaloum', 'Grace', 'grace.nabaloum@email.com', 'Inactif');

-- 25 Livres (variés)
INSERT INTO livres (titre, auteur_id, cat_id, statut) VALUES 
("L'Étranger", 1, 2, 'emprunté'), 
("Les Misérables", 2, 1, 'emprunté'),
("Histoire de l'Algérie", 3, 3, 'disponible'),
("Le Malade imaginaire", 4, 4, 'disponible'),
("Germinal", 5, 1, 'emprunté'),
("La Peste", 1, 2, 'emprunté'),
("Notre-Dame de Paris", 2, 1, 'disponible'),
("Les Soleils des Indépendances", 6, 6, 'emprunté'),
("Ville cruelle", 7, 6, 'disponible'),
("Les Bouts de bois de Dieu", 8, 6, 'emprunté'),
("Murambi, le livre des ossements", 9, 6, 'disponible'),
("Climbié", 10, 6, 'disponible'),
("Verre Cassé", 11, 6, 'emprunté'),
("Americanah", 12, 6, 'emprunté'),
("Things Fall Apart", 13, 6, 'disponible'),
("Go Tell It on the Mountain", 14, 1, 'disponible'),
("Beloved", 15, 1, 'emprunté'),
("Le Tartuffe", 4, 4, 'disponible'),
("L'Assommoir", 5, 1, 'disponible'),
("Le Mythe de Sisyphe", 1, 2, 'disponible'),
("Les Contemplations", 2, 7, 'disponible'),
("Allah n'est pas obligé", 6, 6, 'emprunté'),
("Le Vieux Nègre et la médaille", 7, 6, 'disponible'),
("Les Bouts de bois de Dieu", 8, 6, 'disponible'),
("Le Pleurer-Rire", 9, 6, 'disponible');

-- 15 Emprunts (mix : en cours, rendus, en retard)
INSERT INTO emprunts (livre_id, membre_id, date_emprunt, date_retour, statut) VALUES 
-- Emprunts EN COURS (récents)
(1, 1, '2026-07-10', '2026-07-24', 'en_cours'),
(2, 2, '2026-07-12', '2026-07-26', 'en_cours'),
(5, 3, '2026-07-14', '2026-07-28', 'en_cours'),
(6, 5, '2026-07-15', '2026-07-29', 'en_cours'),
(8, 7, '2026-07-11', '2026-07-25', 'en_cours'),
(10, 9, '2026-07-13', '2026-07-27', 'en_cours'),
(13, 11, '2026-07-16', '2026-07-30', 'en_cours'),
(14, 13, '2026-07-09', '2026-07-23', 'en_cours'),
-- Emprunts EN RETARD
(17, 15, '2026-06-20', '2026-07-04', 'en_retard'),
(22, 16, '2026-06-25', '2026-07-09', 'en_retard'),
(3, 18, '2026-06-15', '2026-06-29', 'en_retard'),
-- Emprunts RENDUS
(4, 4, '2026-06-01', '2026-06-15', 'rendu'),
(7, 6, '2026-06-05', '2026-06-19', 'rendu'),
(11, 8, '2026-06-10', '2026-06-24', 'rendu'),
(12, 10, '2026-06-12', '2026-06-26', 'rendu');

-- Rapports d'exemple
INSERT INTO rapports (titre, contenu) VALUES 
('Rapport mensuel - Juin 2026', 'Analyse des activités de la bibliothèque pour le mois de juin 2026'),
('Statistiques des emprunts - Q2 2026', 'Rapport trimestriel sur les emprunts et retours');

-- NOTE: L'utilisateur admin est créé automatiquement par le système dans auth.php
-- Identifiants: admin / admin123