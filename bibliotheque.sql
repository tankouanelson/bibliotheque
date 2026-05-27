-- =============================================
-- BASE DE DONNÉES : Gestion de Bibliothèque
-- Projet Tuteuré B1 - KEYCE 2025/2026
-- =============================================

CREATE DATABASE IF NOT EXISTS bibliotheque CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bibliotheque;

-- Table des utilisateurs (bibliothécaires)
CREATE TABLE IF NOT EXISTS utilisateur (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    login VARCHAR(50) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    role VARCHAR(20) DEFAULT 'bibliothecaire'
);

-- Table des adhérents
CREATE TABLE IF NOT EXISTS adherent (
    id_adherent INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    adresse VARCHAR(150),
    telephone VARCHAR(20),
    date_inscription DATE NOT NULL
);

-- Table des livres
CREATE TABLE IF NOT EXISTS livre (
    id_livre INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(100) NOT NULL,
    auteur VARCHAR(80) NOT NULL,
    editeur VARCHAR(80),
    genre VARCHAR(40),
    annee INT,
    disponible TINYINT(1) DEFAULT 1
);

-- Table des emprunts
CREATE TABLE IF NOT EXISTS emprunt (
    id_emprunt INT AUTO_INCREMENT PRIMARY KEY,
    id_adherent INT NOT NULL,
    id_livre INT NOT NULL,
    date_emprunt DATE NOT NULL,
    date_retour_prevue DATE NOT NULL,
    date_retour_reelle DATE DEFAULT NULL,
    FOREIGN KEY (id_adherent) REFERENCES adherent(id_adherent) ON DELETE CASCADE,
    FOREIGN KEY (id_livre) REFERENCES livre(id_livre) ON DELETE CASCADE
);

-- =============================================
-- DONNÉES DE TEST
-- =============================================

-- Compte admin (mot de passe : admin123)
INSERT INTO utilisateur (login, mot_de_passe, role) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('biblio', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'bibliothecaire');

-- Adhérents
INSERT INTO adherent (nom, prenom, adresse, telephone, date_inscription) VALUES
('Mbarga', 'Jean-Paul', 'Akwa, Douala', '699123456', '2024-09-01'),
('Fotso', 'Marie', 'Bonanjo, Douala', '677234567', '2024-09-15'),
('Nkemdirim', 'Chidi', 'Bonapriso, Douala', '655345678', '2024-10-01'),
('Biya', 'Sandrine', 'Makepe, Douala', '699456789', '2025-01-10'),
('Kamga', 'Eric', 'Deido, Douala', '677567890', '2025-02-20');

-- Livres
INSERT INTO livre (titre, auteur, editeur, genre, annee, disponible) VALUES
('Le Vieux Nègre et la Médaille', 'Ferdinand Oyono', 'Julliard', 'Roman', 1956, 1),
('Une vie de Boy', 'Ferdinand Oyono', 'Julliard', 'Roman', 1956, 0),
('Mission Terminée', 'Mongo Beti', 'Buchet/Chastel', 'Roman', 1957, 1),
('Ville Cruelle', 'Eza Boto', 'Présence Africaine', 'Roman', 1954, 1),
('Perpétue', 'Mongo Beti', 'Buchet/Chastel', 'Roman', 1974, 0),
('Les bouts de bois de Dieu', 'Ousmane Sembène', 'Pocket', 'Roman historique', 1960, 1),
('L\'Aventure ambiguë', 'Cheikh Hamidou Kane', 'Julliard', 'Philosophique', 1961, 1),
('Algorithmes et Structures de données', 'Thomas Cormen', 'MIT Press', 'Informatique', 2009, 1),
('Réseaux informatiques', 'Andrew Tanenbaum', 'Pearson', 'Informatique', 2011, 0),
('Introduction à la cybersécurité', 'William Stallings', 'Pearson', 'Informatique', 2018, 1);

-- Emprunts
INSERT INTO emprunt (id_adherent, id_livre, date_emprunt, date_retour_prevue, date_retour_reelle) VALUES
(1, 2, '2025-04-01', '2025-04-15', NULL),
(2, 5, '2025-04-10', '2025-04-24', NULL),
(3, 9, '2025-05-01', '2025-05-15', NULL),
(1, 6, '2025-03-01', '2025-03-15', '2025-03-14');

-- =============================================
-- MISE À JOUR v2 : Top 10 littérature africaine
-- =============================================

-- Vider et réinsérer les livres avec données complètes
TRUNCATE TABLE emprunt;
TRUNCATE TABLE livre;

INSERT INTO livre (titre, auteur, editeur, genre, annee, disponible) VALUES
('Le Vieux Nègre et la Médaille',    'Ferdinand Oyono',     'Julliard',          'Roman',            1956, 1),
('Une vie de Boy',                   'Ferdinand Oyono',     'Julliard',          'Roman',            1956, 0),
('Mission Terminée',                 'Mongo Beti',          'Buchet/Chastel',    'Roman',            1957, 1),
("L'Enfant noir",                    'Camara Laye',         'Plon',              'Roman',            1953, 1),
("L'Aventure ambiguë",               'Cheikh Hamidou Kane', 'Julliard',          'Philosophique',    1961, 1),
('Une si longue lettre',             'Mariama Bâ',          'Nouvelles Éditions Africaines', 'Roman', 1979, 0),
('Les bouts de bois de Dieu',        'Ousmane Sembène',     'Pocket',            'Roman historique', 1960, 1),
("Allah n'est pas obligé",           'Ahmadou Kourouma',    'Éditions du Seuil', 'Roman',            2000, 1),
("Amkoullel l'enfant peul",          'Amadou Hampâté Bâ',   'Actes Sud',         'Biographie',       1991, 1),
('Le monde s\'effondre',             'Chinua Achebe',       'Présence Africaine','Roman',            1958, 0),
('Algorithmes et Structures de données','Thomas Cormen',    'MIT Press',         'Informatique',     2009, 1),
('Réseaux informatiques',            'Andrew Tanenbaum',    'Pearson',           'Informatique',     2011, 0),
('Introduction à la cybersécurité',  'William Stallings',   'Pearson',           'Informatique',     2018, 1);

-- Réinsérer les emprunts
INSERT INTO adherent (nom, prenom, adresse, telephone, date_inscription) VALUES
('Mbarga',    'Jean-Paul', 'Akwa, Douala',        '699123456', '2024-09-01'),
('Fotso',     'Marie',     'Bonanjo, Douala',      '677234567', '2024-09-15'),
('Nkemdirim', 'Chidi',     'Bonapriso, Douala',    '655345678', '2024-10-01'),
('Biya',      'Sandrine',  'Makepe, Douala',       '699456789', '2025-01-10'),
('Kamga',     'Eric',      'Deido, Douala',        '677567890', '2025-02-20');

INSERT INTO emprunt (id_adherent, id_livre, date_emprunt, date_retour_prevue) VALUES
(1, 2,  '2025-05-01', '2025-05-15'),
(2, 6,  '2025-05-10', '2025-05-24'),
(3, 10, '2025-05-15', '2025-05-29'),
(4, 12, '2025-05-18', '2025-06-01');
