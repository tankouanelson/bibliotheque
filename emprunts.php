<?php
// =============================================
// emprunts.php - Emprunts en cours
// =============================================

session_start();
define('BASE_URL', '');
require_once 'config/db.php';
require_once 'includes/session.php';

$page_title = 'Emprunts en cours';

$msg = $_SESSION['msg'] ?? null;
$msg_type = $_SESSION['msg_type'] ?? 'success';
$new_id   = $_SESSION['new_emprunt_id'] ?? ($_GET['nouveau'] ?? null);
unset($_SESSION['msg'], $_SESSION['msg_type'], $_SESSION['new_emprunt_id']);

// Traitement retour de livre
if (isset($_GET['retour']) && is_numeric($_GET['retour'])) {
    $id = intval($_GET['retour']);
    // Marquer retour et remettre le livre disponible
    $stmt = $pdo->prepare('
        UPDATE emprunt SET date_retour_reelle = CURDATE() WHERE id_emprunt = ? AND date_retour_reelle IS NULL
    ');
    $stmt->execute([$id]);

    // Récupérer le livre concerné et le remettre disponible
    $stmt2 = $pdo->prepare('SELECT id_livre FROM emprunt WHERE id_emprunt = ?');
    $stmt2->execute([$id]);
    $row = $stmt2->fetch();
    if ($row) {
        $pdo->prepare('UPDATE livre SET disponible = 1 WHERE id_livre = ?')->execute([$row['id_livre']]);
    }

    $_SESSION['msg']      = 'Retour enregistré avec succès.';
    $_SESSION['msg_type'] = 'success';
    header('Location: emprunts.php');
    exit();
}

// Liste des emprunts en cours
$stmt = $pdo->query('
    SELECT e.*,
           CONCAT(a.prenom, " ", a.nom) AS adherent_nom,
           a.telephone,
           l.titre, l.auteur,
           DATEDIFF(CURDATE(), e.date_retour_prevue) AS jours_retard
    FROM emprunt e
    JOIN adherent a ON e.id_adherent = a.id_adherent
    JOIN livre    l ON e.id_livre    = l.id_livre
    WHERE e.date_retour_reelle IS NULL
    ORDER BY e.date_retour_prevue ASC
');
$emprunts = $stmt->fetchAll();

include 'includes/header.php';
?>

<?php if ($msg): ?>
    <div class="alert alert-<?= $msg_type === 'success' ? 'success' : 'error' ?>">
        <?= $msg_type === 'success' ? '✅' : '❌' ?> <?= htmlspecialchars($msg) ?>
        <?php if ($new_id && $msg_type === 'success'): ?>
            &nbsp;&nbsp;
            <a href="facture_pdf.php?id=<?= intval($new_id) ?>" target="_blank"
               style="background:#2d6a4f;color:#fff;padding:6px 14px;border-radius:6px;font-size:13px;font-weight:600;text-decoration:none;margin-left:8px;">
                🖨 Télécharger le reçu PDF
            </a>
        <?php endif; ?>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Emprunts en cours (<?= count($emprunts) ?>)</h2>
        <a href="enregistrer_emprunt.php" class="btn btn-primary btn-sm">＋ Nouvel emprunt</a>
    </div>
    <div class="table-wrap">
        <?php if (empty($emprunts)): ?>
            <div class="empty-state">
                <div class="icon">✅</div>
                <p>Aucun emprunt en cours. Tous les livres sont disponibles !</p>
            </div>
        <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Adhérent</th>
                    <th>Livre</th>
                    <th>Date emprunt</th>
                    <th>Retour prévu</th>
                    <th>Statut</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($emprunts as $e): 
                    $retard = $e['jours_retard'] > 0;
                ?>
                <tr <?= $retard ? 'style="background:var(--red-bg);"' : '' ?>>
                    <td class="text-muted"><?= $e['id_emprunt'] ?></td>
                    <td>
                        <strong><?= htmlspecialchars($e['adherent_nom']) ?></strong>
                        <?php if ($e['telephone']): ?>
                            <div class="text-muted"><?= htmlspecialchars($e['telephone']) ?></div>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?= htmlspecialchars($e['titre']) ?>
                        <div class="text-muted"><?= htmlspecialchars($e['auteur']) ?></div>
                    </td>
                    <td><?= date('d/m/Y', strtotime($e['date_emprunt'])) ?></td>
                    <td><?= date('d/m/Y', strtotime($e['date_retour_prevue'])) ?></td>
                    <td>
                        <?php if ($retard): ?>
                            <span class="badge badge-red">⚠ <?= $e['jours_retard'] ?>j de retard</span>
                        <?php else: ?>
                            <span class="badge badge-yellow">En cours</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div style="display:flex;gap:6px;flex-wrap:wrap;">
                        <a href="emprunts.php?retour=<?= $e['id_emprunt'] ?>"
                           class="btn btn-success btn-sm"
                           onclick="return confirm('Confirmer le retour de ce livre ?')">
                            ✓ Retour
                        </a>
                        <a href="facture_pdf.php?id=<?= $e['id_emprunt'] ?>"
                           class="btn btn-outline btn-sm" target="_blank"
                           title="Télécharger le reçu PDF">
                            🖨 Reçu
                        </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

<!-- Historique des retours -->
<?php
$historique = $pdo->query('
    SELECT e.*,
           CONCAT(a.prenom, " ", a.nom) AS adherent_nom,
           l.titre
    FROM emprunt e
    JOIN adherent a ON e.id_adherent = a.id_adherent
    JOIN livre    l ON e.id_livre    = l.id_livre
    WHERE e.date_retour_reelle IS NOT NULL
    ORDER BY e.date_retour_reelle DESC
    LIMIT 10
')->fetchAll();
?>

<?php if (!empty($historique)): ?>
<div class="card mt-3" style="margin-top:24px;">
    <div class="card-header">
        <h2 class="card-title">Historique des retours (10 derniers)</h2>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Adhérent</th>
                    <th>Livre</th>
                    <th>Emprunté le</th>
                    <th>Retourné le</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($historique as $h): 
                    $en_retard = strtotime($h['date_retour_reelle']) > strtotime($h['date_retour_prevue']);
                ?>
                <tr>
                    <td><?= htmlspecialchars($h['adherent_nom']) ?></td>
                    <td><?= htmlspecialchars($h['titre']) ?></td>
                    <td><?= date('d/m/Y', strtotime($h['date_emprunt'])) ?></td>
                    <td><?= date('d/m/Y', strtotime($h['date_retour_reelle'])) ?></td>
                    <td>
                        <?php if ($en_retard): ?>
                            <span class="badge badge-yellow">Rendu en retard</span>
                        <?php else: ?>
                            <span class="badge badge-green">✓ Dans les délais</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
