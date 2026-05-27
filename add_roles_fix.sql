-- =============================================
-- CORRECTION : Système de rôles hiérarchiques
-- =============================================

SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE TABLE utilisateur;
SET FOREIGN_KEY_CHECKS = 1;

-- Étape 1 : Convertir en VARCHAR d'abord
ALTER TABLE utilisateur MODIFY role VARCHAR(50) DEFAULT 'assistant';

-- Étape 2 : Recréer en ENUM avec les nouveaux rôles
ALTER TABLE utilisateur MODIFY role ENUM(
    'directeur',
    'responsable_bibliotheque',
    'bibliothecaire',
    'assistant'
) DEFAULT 'assistant';

-- Étape 3 : Insérer les 4 comptes
-- Mot de passe pour tous : password
INSERT INTO utilisateur (login, mot_de_passe, role) VALUES
('directeur',     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'directeur'),
('responsable',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'responsable_bibliotheque'),
('bibliothecaire','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'bibliothecaire'),
('assistant',     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'assistant');
