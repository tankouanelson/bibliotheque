-- =============================================
-- MISE À JOUR : Comptes avec mots de passe uniques
-- =============================================

SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE TABLE utilisateur;
SET FOREIGN_KEY_CHECKS = 1;

-- Mots de passe (à communiquer séparément à chaque utilisateur) :
-- directeur      → Keyce@Dir2025!
-- responsable    → Keyce@Resp2025!
-- bibliothecaire → Keyce@Bibl2025!
-- assistant      → Keyce@Asst2025!

INSERT INTO utilisateur (login, mot_de_passe, role) VALUES
('directeur',      '$2b$10$Di8emSMOdDNNHKauRLMaae5ZYIQTiTrzIT0u5oYSXaimXHh5ALq1W', 'directeur'),
('responsable',    '$2b$10$GLXKrmo7tLEPu.jc0sgYZ.fQ/eghpRvuznXfJjNA2Uetq8kBnjYX2', 'responsable_bibliotheque'),
('bibliothecaire', '$2b$10$bZt1/VWlvuY2V/4NFK/kiecOcX6I1pLaEltj0fkm2Fiw8h4dNX2Lq', 'bibliothecaire'),
('assistant',      '$2b$10$8wTsenx/kq.gbSbWGmwdo.OIX5i7Oaa6ZYKDranSj4MDm1PV.S4MK', 'assistant');
