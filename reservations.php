<?php
// =============================================
// reservations.php — Gestion des réservations (admin)
// =============================================

session_start();
define('BASE_URL', '');
require_once 'config/db.php';
require_once 'includes/session.php';
require_once 'includes/roles.php';
requirePermission('reservations');

$page_title = 'Réservations en ligne';

$msg      = $_SESSION['msg']      ?? null;
$msg_type = $_SESSION['msg_type'] ?? 'success';
unset($_SESSION['msg'], $_SESSION['msg_type']);

// Actions
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id     = intval($_GET['id']);
    $action = $_GET['action'];

    if ($action === 'confirmer') {
        $pdo->prepare("UPDATE reservation SET statut = 'confirmee' WHERE id_reservation = ?")
            ->execute([$id]);
        $_SESSION['msg']      = 'Réservation confirmée.';
        $_SESSION['msg_type'] = 'success';
    } elseif ($action === 'annuler') {
        $pdo->prepare("UPDATE reservation SET statut = 'annulee' WHERE id_reservation = ?")
            ->execute([$id]);
        $_SESSION['msg']      = 'Réservation annulée.';
        $_SESSION['msg_type'] = 'error';
    } elseif ($action === 'supprimer') {
        $pdo->prepare("DELETE FROM reservation WHERE id_reservation = ?")
            ->execute([$id]);
        $_SESSION['msg']      = 'Réservation supprimée.';
        $_SESSION['msg_type'] = 'success';
    }
    header('Location: reservations.php');
    exit();
}

// Filtre statut
$filtre = $_GET['filtre'] ?? 'en_attente';
$where  = $filtre !== 'tous' ? "WHERE r.statut = '$filtre'" : '';

$reservations = $pdo->query("
    SELECT r.*, l.titre, l.auteur, l.disponible
    FROM reservation r
    JOIN livre l ON r.id_livre = l.id_livre
    $where
    ORDER BY r.date_reservation DESC
")->fetchAll();

// Compteurs
$counts = $pdo->query("
    SELECT statut, COUNT(*) as nb FROM reservation GROUP BY statut
")->fetchAll(PDO::FETCH_KEY_PAIR);

include 'includes/header.php';
?>

<?php if ($msg): ?>
<div class="alert alert-<?= $msg_type === 'success' ? 'success' : 'error' ?>">
    <?= $msg_type === 'success' ? '✅' : '❌' ?> <?= htmlspecialchars($msg) ?>
</div>
<?php endif; ?>

<!-- Compteurs rapides -->
<div style="display:flex;gap:14px;margin-bottom:24px;flex-wrap:wrap">
    <div class="card" style="flex:1;min-width:150px;border-left:4px solid #e8a030">
        <div style="padding:16px 20px">
            <div style="font-size:11px;color:var(--text-muted);text-transform:uppercase;letter-spacing:.06em">En attente</div>
            <div style="font-size:28px;font-weight:700;color:#7d6608;font-family:'Playfair Display',serif"><?= $counts['en_attente'] ?? 0 ?></div>
        </div>
    </div>
    <div class="card" style="flex:1;min-width:150px;border-left:4px solid var(--green)">
        <div style="padding:16px 20px">
            <div style="font-size:11px;color:var(--text-muted);text-transform:uppercase;letter-spacing:.06em">Confirmées</div>
            <div style="font-size:28px;font-weight:700;color:var(--green);font-family:'Playfair Display',serif"><?= $counts['confirmee'] ?? 0 ?></div>
        </div>
    </div>
    <div class="card" style="flex:1;min-width:150px;border-left:4px solid var(--red)">
        <div style="padding:16px 20px">
            <div style="font-size:11px;color:var(--text-muted);text-transform:uppercase;letter-spacing:.06em">Annulées</div>
            <div style="font-size:28px;font-weight:700;color:var(--red);font-family:'Playfair Display',serif"><?= $counts['annulee'] ?? 0 ?></div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Réservations (<?= count($reservations) ?>)</h2>
        <div class="filters" style="margin-bottom:0">
            <a href="reservations.php?filtre=en_attente" class="filter-btn <?= $filtre==='en_attente'?'active':'' ?>">⏳ En attente (<?= $counts['en_attente'] ?? 0 ?>)</a>
            <a href="reservations.php?filtre=confirmee"  class="filter-btn <?= $filtre==='confirmee'?'active':'' ?>">✓ Confirmées</a>
            <a href="reservations.php?filtre=annulee"    class="filter-btn <?= $filtre==='annulee'?'active':'' ?>">✗ Annulées</a>
            <a href="reservations.php?filtre=tous"       class="filter-btn <?= $filtre==='tous'?'active':'' ?>">Toutes</a>
        </div>
    </div>
    <div class="table-wrap">
        <?php if (empty($reservations)): ?>
        <div class="empty-state">
            <div class="icon">📋</div>
            <p>Aucune réservation <?= $filtre !== 'tous' ? '"'.$filtre.'"' : '' ?> pour le moment.</p>
        </div>
        <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Lecteur</th>
                    <th>Livre demandé</th>
                    <th>Date demande</th>
                    <th>Disponibilité livre</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($reservations as $r): ?>
                <tr>
                    <td class="text-muted"><?= $r['id_reservation'] ?></td>
                    <td>
                        <strong><?= htmlspecialchars($r['prenom'].' '.$r['nom']) ?></strong>
                        <div class="text-muted">📞 <?= htmlspecialchars($r['telephone']) ?></div>
                        <?php if ($r['email']): ?>
                        <div class="text-muted">✉ <?= htmlspecialchars($r['email']) ?></div>
                        <?php endif; ?>
                        <?php if ($r['message']): ?>
                        <div class="text-muted" style="margin-top:4px;font-style:italic">
                            "<?= htmlspecialchars(substr($r['message'], 0, 60)) ?><?= strlen($r['message']) > 60 ? '…' : '' ?>"
                        </div>
                        <?php endif; ?>
                    </td>
                    <td>
                        <strong><?= htmlspecialchars($r['titre']) ?></strong>
                        <div class="text-muted"><?= htmlspecialchars($r['auteur']) ?></div>
                    </td>
                    <td><?= date('d/m/Y H:i', strtotime($r['date_reservation'])) ?></td>
                    <td>
                        <?php if ($r['disponible']): ?>
                            <span class="badge badge-green">✓ Disponible maintenant</span>
                        <?php else: ?>
                            <span class="badge badge-red">Emprunté</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($r['statut'] === 'en_attente'): ?>
                            <span class="badge badge-yellow">⏳ En attente</span>
                        <?php elseif ($r['statut'] === 'confirmee'): ?>
                            <span class="badge badge-green">✓ Confirmée</span>
                        <?php else: ?>
                            <span class="badge badge-red">✗ Annulée</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div style="display:flex;gap:5px;flex-wrap:wrap">
                        <?php if ($r['statut'] === 'en_attente'): ?>
                            <a href="reservations.php?action=confirmer&id=<?= $r['id_reservation'] ?>"
                               class="btn btn-success btn-sm"
                               onclick="return confirm('Confirmer cette réservation ?')">✓</a>
                            <a href="reservations.php?action=annuler&id=<?= $r['id_reservation'] ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Annuler cette réservation ?')">✗</a>
                        <?php endif; ?>
                            <a href="reservations.php?action=supprimer&id=<?= $r['id_reservation'] ?>"
                               class="btn btn-outline btn-sm"
                               onclick="return confirm('Supprimer définitivement ?')">🗑</a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
