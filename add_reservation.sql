-- =============================================
-- AJOUT TABLE RÉSERVATIONS
-- À exécuter dans HeidiSQL
-- =============================================

CREATE TABLE IF NOT EXISTS reservation (
    id_reservation  INT AUTO_INCREMENT PRIMARY KEY,
    nom             VARCHAR(80)  NOT NULL,
    prenom          VARCHAR(80)  NOT NULL,
    telephone       VARCHAR(20)  NOT NULL,
    email           VARCHAR(120),
    id_livre        INT          NOT NULL,
    date_reservation DATETIME    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    statut          ENUM('en_attente','confirmee','annulee') DEFAULT 'en_attente',
    message         TEXT,
    FOREIGN KEY (id_livre) REFERENCES livre(id_livre) ON DELETE CASCADE
);
