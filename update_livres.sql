-- =============================================
-- MISE À JOUR : 51 livres complets
-- Exécuter dans HeidiSQL sur la base bibliotheque
-- =============================================

SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE TABLE emprunt;
TRUNCATE TABLE livre;
SET FOREIGN_KEY_CHECKS = 1;

INSERT INTO livre (titre, auteur, editeur, genre, annee, disponible) VALUES
-- Romans africains
('Le Vieux Nègre et la Médaille','Ferdinand Oyono','Julliard','Roman',1956,1),
('Une vie de Boy','Ferdinand Oyono','Julliard','Roman',1956,0),
('Mission Terminée','Mongo Beti','Buchet/Chastel','Roman',1957,1),
("L'Enfant noir",'Camara Laye','Plon','Roman',1953,1),
("L'Aventure ambiguë",'Cheikh Hamidou Kane','Julliard','Philosophique',1961,1),
('Une si longue lettre','Mariama Bâ','Nouvelles Éd. Africaines','Roman',1979,0),
('Les bouts de bois de Dieu','Ousmane Sembène','Pocket','Roman historique',1960,1),
("Allah n'est pas obligé",'Ahmadou Kourouma','Éd. du Seuil','Roman',2000,1),
("Amkoullel l'enfant peul",'Amadou Hampâté Bâ','Actes Sud','Biographie',1991,1),
("Le monde s'effondre",'Chinua Achebe','Présence Africaine','Roman',1958,0),
('Perpétue','Mongo Beti','Buchet/Chastel','Roman',1974,1),
('Ville Cruelle','Eza Boto','Présence Africaine','Roman',1954,1),
-- Littérature mondiale
('Cent ans de solitude','Gabriel García Márquez','Seuil','Roman',1967,1),
('Crime et Châtiment','Fiodor Dostoïevski','Gallimard','Roman',1866,1),
('Guerre et Paix','Léon Tolstoï','Gallimard','Roman',1869,1),
('Les Misérables','Victor Hugo','Gallimard','Roman',1862,1),
('Madame Bovary','Gustave Flaubert','Gallimard','Roman',1857,0),
('Germinal','Émile Zola','Gallimard','Roman',1885,1),
('Le Père Goriot','Honoré de Balzac','Gallimard','Roman',1835,1),
('Le Rouge et le Noir','Stendhal','Gallimard','Roman',1830,1),
("L'Étranger",'Albert Camus','Gallimard','Roman',1942,1),
('La Peste','Albert Camus','Gallimard','Roman',1947,0),
('Le Petit Prince','Antoine de Saint-Exupéry','Gallimard','Roman',1943,1),
('La Nausée','Jean-Paul Sartre','Gallimard','Roman',1938,1),
-- Philosophie
('Discours de la Méthode','René Descartes','GF Flammarion','Philosophie',1637,1),
('Du Contrat Social','Jean-Jacques Rousseau','GF Flammarion','Philosophie',1762,1),
('Ainsi parlait Zarathoustra','Friedrich Nietzsche','Gallimard','Philosophie',1883,1),
('Critique de la raison pure','Emmanuel Kant','PUF','Philosophie',1781,1),
-- Informatique
('Introduction to Algorithms','Thomas Cormen','MIT Press','Informatique',2009,1),
('Réseaux Informatiques','Andrew Tanenbaum','Pearson','Informatique',2011,0),
('Introduction à la Cybersécurité','William Stallings','Pearson','Informatique',2018,1),
('Clean Code','Robert C. Martin','Prentice Hall','Informatique',2008,1),
('Design Patterns','Gang of Four','Addison-Wesley','Informatique',1994,1),
('La Bible Linux','Christopher Negus','Wiley','Informatique',2020,1),
('Python Crash Course','Eric Matthes','No Starch Press','Informatique',2019,1),
('JavaScript: The Good Parts','Douglas Crockford','O\'Reilly','Informatique',2008,1),
('PHP & MySQL Web Development','Luke Welling','Addison-Wesley','Informatique',2017,0),
('Database System Concepts','Abraham Silberschatz','McGraw-Hill','Informatique',2019,1),
('Computer Networks','James Kurose','Pearson','Informatique',2016,1),
-- Développement personnel
('Les 7 habitudes des gens efficaces','Stephen Covey','First','Développement personnel',1989,1),
("L'Intelligence émotionnelle",'Daniel Goleman','Pocket','Développement personnel',1995,1),
("L'Art de la Guerre",'Sun Tzu','Mille et une nuits','Philosophie',-500,1),
-- Gestion & Entrepreneuriat
('The Lean Startup','Eric Ries','Pearson','Gestion',2011,1),
('Good to Great','Jim Collins','HarperBusiness','Gestion',2001,1),
('Zero to One','Peter Thiel','Crown Business','Gestion',2014,1),
-- Sciences
('Une brève histoire du temps','Stephen Hawking','Flammarion','Sciences',1988,1),
("De l'origine des espèces",'Charles Darwin','GF Flammarion','Sciences',1859,1),
('Cosmos','Carl Sagan','Marabout','Sciences',1980,1),
-- Droit & Économie
('Droit des Affaires','Yves Reinhard','Lexisnexis','Droit',2018,1),
("Principes d'Économie",'N. Gregory Mankiw','De Boeck','Économie',2020,1),
('Gestion de Projet','Harold Kerzner','Wiley','Gestion',2017,1);

-- Réinsérer les adhérents
INSERT INTO adherent (nom, prenom, adresse, telephone, date_inscription) VALUES
('Mbarga','Jean-Paul','Akwa, Douala','699123456','2024-09-01'),
('Fotso','Marie','Bonanjo, Douala','677234567','2024-09-15'),
('Nkemdirim','Chidi','Bonapriso, Douala','655345678','2024-10-01'),
('Biya','Sandrine','Makepe, Douala','699456789','2025-01-10'),
('Kamga','Eric','Deido, Douala','677567890','2025-02-20'),
('Nana Warren','Nelson','Bonapriso, Douala','690000001','2025-05-25');

-- Emprunts
INSERT INTO emprunt (id_adherent, id_livre, date_emprunt, date_retour_prevue) VALUES
(1,2,'2025-05-01','2025-05-15'),
(2,6,'2025-05-10','2025-05-24'),
(3,10,'2025-05-15','2025-05-29'),
(4,30,'2025-05-18','2025-06-01'),
(5,22,'2025-05-20','2025-06-03'),
(6,4,'2026-05-25','2026-06-08');
