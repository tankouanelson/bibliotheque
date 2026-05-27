<?php
// =============================================
// facture_pdf.php — Génération de la facture d'emprunt
// Appelé via : facture_pdf.php?id=ID_EMPRUNT
// =============================================

session_start();
define('BASE_URL', '');
require_once 'config/db.php';
require_once 'includes/session.php';

$id = intval($_GET['id'] ?? 0);
if (!$id) {
    header('Location: emprunts.php');
    exit();
}

// Récupérer les données de l'emprunt
$stmt = $pdo->prepare('
    SELECT e.*,
           a.nom, a.prenom, a.adresse, a.telephone,
           l.titre, l.auteur, l.editeur, l.genre, l.annee
    FROM emprunt e
    JOIN adherent a ON e.id_adherent = a.id_adherent
    JOIN livre    l ON e.id_livre    = l.id_livre
    WHERE e.id_emprunt = ?
');
$stmt->execute([$id]);
$data = $stmt->fetch();

if (!$data) {
    header('Location: emprunts.php');
    exit();
}

// Chemin FPDF — à ajuster selon votre installation
$fpdf_path = __DIR__ . '/lib/fpdf.php';

// ===== VÉRIFICATION FPDF =====
if (!file_exists($fpdf_path)) {
    // Fallback : générer une page HTML imprimable si FPDF absent
    genererFactureHTML($data);
    exit();
}

require_once $fpdf_path;

// ===== GÉNÉRATION PDF FPDF =====
class FacturePDF extends FPDF {
    
    function Header() {
        // Bande d'en-tête couleur
        $this->SetFillColor(44, 36, 22);
        $this->Rect(0, 0, 210, 40, 'F');
        
        // Icône/Logo textuel
        $this->SetFont('Arial', 'B', 22);
        $this->SetTextColor(255, 255, 255);
        $this->SetXY(15, 10);
        $this->Cell(0, 10, chr(128218) . ' KnowledgeLib', 0, 1);
        
        $this->SetFont('Arial', '', 10);
        $this->SetTextColor(200, 190, 168);
        $this->SetX(15);
        $this->Cell(0, 6, 'Bibliotheque KEYCE Informatique - Douala, Cameroun', 0, 1);
        
        $this->SetFont('Arial', '', 9);
        $this->SetX(15);
        $this->Cell(0, 6, 'Annee academique 2025/2026', 0, 1);
        
        // Badge "RECU D'EMPRUNT" à droite
        $this->SetFillColor(139, 58, 26);
        $this->SetXY(140, 12);
        $this->SetFont('Arial', 'B', 10);
        $this->SetTextColor(255, 255, 255);
        $this->Cell(55, 8, 'RECU D\'EMPRUNT', 1, 0, 'C', true);
        
        $this->Ln(5);
    }
    
    function Footer() {
        $this->SetY(-20);
        $this->SetFillColor(44, 36, 22);
        $this->Rect(0, $this->GetY(), 210, 20, 'F');
        $this->SetFont('Arial', 'I', 8);
        $this->SetTextColor(150, 140, 120);
        $this->Cell(0, 5, 'KnowledgeLib - KEYCE Informatique & Intelligence Artificielle - Bonapriso, Douala', 0, 1, 'C');
        $this->Cell(0, 5, 'Ce document fait office de justificatif d\'emprunt. Conservez-le jusqu\'au retour du livre.', 0, 0, 'C');
    }
    
    function SectionTitle($titre) {
        $this->SetFillColor(240, 235, 224);
        $this->SetTextColor(44, 36, 22);
        $this->SetFont('Arial', 'B', 10);
        $this->SetDrawColor(221, 214, 196);
        $this->Cell(0, 8, '  ' . $titre, 'LB', 1, 'L', true);
        $this->Ln(2);
    }
    
    function InfoRow($label, $valeur, $highlight = false) {
        $this->SetFont('Arial', 'B', 9);
        $this->SetTextColor(100, 90, 70);
        $this->SetX(20);
        $this->Cell(55, 7, $label . ' :', 0, 0);
        
        $this->SetFont('Arial', '', 9);
        if ($highlight) {
            $this->SetTextColor(139, 58, 26);
            $this->SetFont('Arial', 'B', 9);
        } else {
            $this->SetTextColor(44, 36, 22);
        }
        $this->Cell(0, 7, $valeur, 0, 1);
    }
}

$pdf = new FacturePDF('P', 'mm', 'A4');
$pdf->SetMargins(15, 45, 15);
$pdf->SetAutoPageBreak(true, 25);
$pdf->AddPage();
$pdf->SetFont('Arial', '', 10);

// ===== Numéro et date =====
$pdf->SetY(48);
$pdf->SetFont('Arial', '', 9);
$pdf->SetTextColor(120, 110, 90);
$no_facture = 'EMP-' . date('Y') . '-' . str_pad($data['id_emprunt'], 4, '0', STR_PAD_LEFT);
$pdf->Cell(0, 6, 'N\u00b0 : ' . $no_facture . '   |   Date d\'emission : ' . date('d/m/Y'), 0, 1, 'R');
$pdf->Ln(4);

// ===== Section Adhérent =====
$pdf->SectionTitle('INFORMATIONS DE L\'ADHERENT');
$pdf->InfoRow('Nom complet', strtoupper($data['prenom']) . ' ' . strtoupper($data['nom']));
$pdf->InfoRow('Telephone', $data['telephone'] ?? 'Non renseigne');
$pdf->InfoRow('Adresse', $data['adresse'] ?? 'Non renseignee');
$pdf->InfoRow('ID Adherent', '#' . $data['id_adherent']);
$pdf->Ln(6);

// ===== Section Livre =====
$pdf->SectionTitle('LIVRE EMPRUNTE');
$pdf->InfoRow('Titre', $data['titre'], true);
$pdf->InfoRow('Auteur', $data['auteur']);
$pdf->InfoRow('Editeur', $data['editeur'] ?? '—');
$pdf->InfoRow('Genre', $data['genre'] ?? '—');
$pdf->InfoRow('Annee', $data['annee'] ?? '—');
$pdf->Ln(6);

// ===== Section Emprunt =====
$pdf->SectionTitle('DETAILS DE L\'EMPRUNT');
$pdf->InfoRow('Date d\'emprunt', date('d/m/Y', strtotime($data['date_emprunt'])));
$pdf->InfoRow('Date de retour prevue', date('d/m/Y', strtotime($data['date_retour_prevue'])), true);
$duree = round((strtotime($data['date_retour_prevue']) - strtotime($data['date_emprunt'])) / 86400);
$pdf->InfoRow('Duree du pret', $duree . ' jours');

if ($data['date_retour_reelle']) {
    $pdf->InfoRow('Date retour effective', date('d/m/Y', strtotime($data['date_retour_reelle'])));
    $statut = 'RETOURNE';
} else {
    $statut = 'EN COURS D\'EMPRUNT';
}
$pdf->Ln(8);

// ===== Badge statut =====
if ($data['date_retour_reelle']) {
    $pdf->SetFillColor(45, 106, 79);
    $couleur_texte = [255, 255, 255];
} else {
    $pdf->SetFillColor(139, 58, 26);
    $couleur_texte = [255, 255, 255];
}
$pdf->SetX(20);
$pdf->SetFont('Arial', 'B', 11);
$pdf->SetTextColor($couleur_texte[0], $couleur_texte[1], $couleur_texte[2]);
$pdf->Cell(80, 10, $statut, 0, 1, 'C', true);
$pdf->Ln(8);

// ===== Conditions =====
$pdf->SetFillColor(253, 240, 232);
$pdf->SetDrawColor(221, 180, 160);
$pdf->SetX(15);
$pdf->SetFont('Arial', 'B', 9);
$pdf->SetTextColor(139, 58, 26);
$pdf->Cell(0, 6, '  CONDITIONS ET RAPPELS', 'LT', 1, 'L', true);

$pdf->SetFont('Arial', '', 8);
$pdf->SetTextColor(80, 60, 40);
$conditions = [
    'Le livre doit etre retourne avant le ' . date('d/m/Y', strtotime($data['date_retour_prevue'])) . '.',
    'Tout retard pourra entrainer une suspension temporaire des privileges d\'emprunt.',
    'En cas de perte ou deterioration, l\'adherent sera responsable du remplacement.',
    'Le livre doit etre rendu en bon etat a la bibliotheque.',
];
foreach ($conditions as $c) {
    $pdf->SetX(20);
    $pdf->Cell(5, 6, chr(149), 0, 0);
    $pdf->Cell(0, 6, $c, 0, 1);
}
$pdf->Ln(8);

// ===== Zone de signature =====
$pdf->SetDrawColor(200, 190, 175);
$pdf->SetFont('Arial', '', 8);
$pdf->SetTextColor(100, 90, 70);

$pdf->SetX(20);
$pdf->Cell(80, 6, 'Signature du bibliothecaire :', 0, 0);
$pdf->SetX(115);
$pdf->Cell(0, 6, 'Signature de l\'adherent :', 0, 1);

$pdf->SetX(20);
$pdf->Cell(80, 20, '', 'B', 0);
$pdf->SetX(115);
$pdf->Cell(75, 20, '', 'B', 1);

// ===== Output =====
$nom_fichier = 'Facture_Emprunt_' . $no_facture . '.pdf';
$pdf->Output('D', $nom_fichier);
exit();


// ===== FALLBACK HTML (si FPDF non installé) =====
function genererFactureHTML($data) {
    $no = 'EMP-' . date('Y') . '-' . str_pad($data['id_emprunt'], 4, '0', STR_PAD_LEFT);
    $duree = round((strtotime($data['date_retour_prevue']) - strtotime($data['date_emprunt'])) / 86400);
    ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Reçu d'emprunt <?= $no ?></title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=DM+Sans:wght@400;500;600&display=swap');
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'DM Sans',sans-serif; background:#f5f0e8; color:#2c2416; }
        .page { max-width:680px; margin:0 auto; background:#fff; }
        .header { background:#2c2416; color:#fff; padding:28px 36px; display:flex; justify-content:space-between; align-items:center; }
        .brand { font-family:'Playfair Display',serif; font-size:24px; }
        .brand small { display:block; font-family:'DM Sans',sans-serif; font-size:11px; color:#a09070; font-weight:400; margin-top:4px; }
        .badge-receipt { background:#8b3a1a; color:#fff; padding:6px 16px; border-radius:4px; font-size:12px; font-weight:600; letter-spacing:.06em; }
        .meta { background:#f5f0e8; padding:10px 36px; display:flex; justify-content:flex-end; font-size:12px; color:#7a6a50; border-bottom:1px solid #ddd6c4; }
        .body { padding:32px 36px; }
        .section { margin-bottom:24px; }
        .section-title { background:#f0ebe0; color:#2c2416; font-size:11px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; padding:7px 14px; border-left:3px solid #8b3a1a; margin-bottom:12px; }
        .info-grid { display:grid; grid-template-columns:160px 1fr; gap:6px 0; }
        .label { font-size:12px; color:#8a7a60; font-weight:500; padding:4px 0; }
        .value { font-size:13px; color:#2c2416; padding:4px 0; }
        .value.accent { color:#8b3a1a; font-weight:700; font-size:14px; }
        .status { display:inline-block; background:#8b3a1a; color:#fff; padding:8px 24px; border-radius:4px; font-size:13px; font-weight:700; letter-spacing:.04em; margin:16px 0; }
        .conditions { background:#fdf0e8; border:1px solid #e8c4a8; border-radius:6px; padding:16px 20px; margin-top:20px; }
        .conditions h4 { font-size:11px; color:#8b3a1a; text-transform:uppercase; letter-spacing:.06em; margin-bottom:10px; }
        .conditions li { font-size:12px; color:#6b5035; margin-bottom:6px; padding-left:4px; }
        .signatures { display:grid; grid-template-columns:1fr 1fr; gap:24px; margin-top:32px; }
        .sig-box { border-top:2px solid #ddd6c4; padding-top:8px; }
        .sig-label { font-size:11px; color:#8a7a60; }
        .sig-space { height:60px; }
        .footer { background:#2c2416; color:#7a6a50; text-align:center; padding:14px; font-size:11px; margin-top:32px; }
        @media print {
            body { background:#fff; }
            .page { box-shadow:none; }
            .no-print { display:none; }
        }
    </style>
</head>
<body>
<div class="no-print" style="background:#2c2416;color:#e8dfc8;padding:14px 24px;text-align:center;font-family:'DM Sans',sans-serif;font-size:14px;">
    📄 Pour imprimer : <strong>Ctrl+P</strong> (Windows) ou <strong>Cmd+P</strong> (Mac)
    &nbsp;&nbsp;|&nbsp;&nbsp;
    <a href="emprunts.php" style="color:#c4a070;">← Retour aux emprunts</a>
    &nbsp;&nbsp;|&nbsp;&nbsp;
    <a href="#" onclick="window.print()" style="color:#fff;font-weight:600;background:#8b3a1a;padding:6px 16px;border-radius:4px;text-decoration:none;">🖨 Imprimer</a>
    &nbsp;&nbsp;
    <small style="color:#7a6a50;">(FPDF non installé — version HTML)</small>
</div>

<div class="page">
    <div class="header">
        <div class="brand">📚 KnowledgeLib <small>KEYCE Informatique • Douala, Cameroun • 2025/2026</small></div>
        <div class="badge-receipt">REÇU D'EMPRUNT</div>
    </div>
    <div class="meta">N° <?= $no ?> &nbsp;|&nbsp; Émis le <?= date('d/m/Y à H:i') ?></div>

    <div class="body">

        <div class="section">
            <div class="section-title">Informations de l'adhérent</div>
            <div class="info-grid">
                <span class="label">Nom complet</span>
                <span class="value"><?= htmlspecialchars(strtoupper($data['prenom']) . ' ' . strtoupper($data['nom'])) ?></span>
                <span class="label">Téléphone</span>
                <span class="value"><?= htmlspecialchars($data['telephone'] ?? 'Non renseigné') ?></span>
                <span class="label">Adresse</span>
                <span class="value"><?= htmlspecialchars($data['adresse'] ?? 'Non renseignée') ?></span>
                <span class="label">N° Adhérent</span>
                <span class="value">#<?= $data['id_adherent'] ?></span>
            </div>
        </div>

        <div class="section">
            <div class="section-title">Livre emprunté</div>
            <div class="info-grid">
                <span class="label">Titre</span>
                <span class="value accent"><?= htmlspecialchars($data['titre']) ?></span>
                <span class="label">Auteur</span>
                <span class="value"><?= htmlspecialchars($data['auteur']) ?></span>
                <span class="label">Éditeur</span>
                <span class="value"><?= htmlspecialchars($data['editeur'] ?? '—') ?></span>
                <span class="label">Genre</span>
                <span class="value"><?= htmlspecialchars($data['genre'] ?? '—') ?></span>
                <span class="label">Année</span>
                <span class="value"><?= $data['annee'] ?? '—' ?></span>
            </div>
        </div>

        <div class="section">
            <div class="section-title">Détails de l'emprunt</div>
            <div class="info-grid">
                <span class="label">Date d'emprunt</span>
                <span class="value"><?= date('d/m/Y', strtotime($data['date_emprunt'])) ?></span>
                <span class="label">Retour prévu le</span>
                <span class="value accent"><?= date('d/m/Y', strtotime($data['date_retour_prevue'])) ?></span>
                <span class="label">Durée du prêt</span>
                <span class="value"><?= $duree ?> jours</span>
                <?php if ($data['date_retour_reelle']): ?>
                <span class="label">Retour effectif</span>
                <span class="value"><?= date('d/m/Y', strtotime($data['date_retour_reelle'])) ?></span>
                <?php endif; ?>
            </div>
            <div>
                <span class="status">
                    <?= $data['date_retour_reelle'] ? '✓ LIVRE RETOURNÉ' : '🔄 EN COURS D\'EMPRUNT' ?>
                </span>
            </div>
        </div>

        <div class="conditions">
            <h4>⚠ Conditions & Rappels</h4>
            <ul style="list-style:none;">
                <li>• Le livre doit être retourné avant le <strong><?= date('d/m/Y', strtotime($data['date_retour_prevue'])) ?></strong>.</li>
                <li>• Tout retard pourra entraîner une suspension temporaire des privilèges d'emprunt.</li>
                <li>• En cas de perte ou détérioration, l'adhérent sera responsable du remplacement.</li>
                <li>• Le livre doit être rendu en bon état à la bibliothèque.</li>
            </ul>
        </div>

        <div class="signatures">
            <div class="sig-box"><div class="sig-label">Signature du bibliothécaire :</div><div class="sig-space"></div></div>
            <div class="sig-box"><div class="sig-label">Signature de l'adhérent :</div><div class="sig-space"></div></div>
        </div>
    </div>

    <div class="footer">KnowledgeLib — KEYCE Informatique & Intelligence Artificielle, Bonapriso, Douala<br>
    Ce document fait office de justificatif d'emprunt. Conservez-le jusqu'au retour du livre.</div>
</div>
</body>
</html>
<?php
}
