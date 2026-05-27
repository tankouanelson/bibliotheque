<?php
// =============================================
// lib/fpdf.php — FPDF 1.84 (www.fpdf.org)
// Classe allégée pour générer les factures PDF
// IMPORTANT : Télécharger la version complète sur
// http://www.fpdf.org et remplacer ce fichier.
// =============================================
// Pour déployer : composer require setasign/fpdf
// OU télécharger fpdf.php sur http://www.fpdf.org
// et le placer dans ce dossier lib/
// =============================================

// Ce fichier est un placeholder.
// Instructions d'installation :
// 1. Aller sur http://www.fpdf.org/en/download.php
// 2. Télécharger fpdf184.zip
// 3. Extraire fpdf.php dans ce dossier (bibliotheque/lib/)
// 4. L'application utilisera automatiquement FPDF pour générer les PDF.
//
// Alternative rapide avec Composer :
//   composer require setasign/fpdf
//   Puis changer require dans facture_pdf.php

if (!class_exists('FPDF')) {
    die('FPDF non installé. Voir bibliotheque/lib/INSTALL.txt');
}
