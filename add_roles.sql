-- =============================================
-- MISE À JOUR : Système de rôles hiérarchiques
-- Exécuter dans HeidiSQL
-- =============================================

-- Mise à jour table utilisateur avec rôles
ALTER TABLE utilisateur MODIFY role ENUM(
    'directeur',
    'responsable_bibliotheque', 
    'bibliothecaire',
    'assistant'
) DEFAULT 'assistant';

-- Supprimer les anciens comptes et recréer avec rôles
TRUNCATE TABLE utilisateur;

-- Directeur (accès total)
INSERT INTO utilisateur (login, mot_de_passe, role) VALUES
('directeur', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'directeur'),
-- Responsable bibliothèque (accès presque total)
('responsable', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'responsable_bibliotheque'),
-- Bibliothécaire (accès opérationnel)
('bibliothecaire', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'bibliothecaire'),
-- Assistant (accès limité - consultation + emprunts seulement)
('assistant', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'assistant');
-- Mot de passe par défaut pour tous : password
