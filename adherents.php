<?php
// =============================================
// adherents.php - Liste des adhérents
// =============================================

session_start();
define('BASE_URL', '');
require_once 'config/db.php';
require_once 'includes/session.php';

$page_title = 'Gestion des adhérents';

$msg = $_SESSION['msg'] ?? null;
$msg_type = $_SESSION['msg_type'] ?? 'success';
unset($_SESSION['msg'], $_SESSION['msg_type']);

// Recherche
$search = trim($_GET['q'] ?? '');
if ($search) {
    $like = "%$search%";
    $stmt = $pdo->prepare('
        SELECT a.*, COUNT(e.id_emprunt) AS nb_emprunts_cours
        FROM adherent a
        LEFT JOIN emprunt e ON a.id_adherent = e.id_adherent AND e.date_retour_reelle IS NULL
        WHERE a.nom LIKE ? OR a.prenom LIKE ? OR a.telephone LIKE ?
        GROUP BY a.id_adherent
        ORDER BY a.nom, a.prenom
    ');
    $stmt->execute([$like, $like, $like]);
} else {
    $stmt = $pdo->query('
        SELECT a.*, COUNT(e.id_emprunt) AS nb_emprunts_cours
        FROM adherent a
        LEFT JOIN emprunt e ON a.id_adherent = e.id_adherent AND e.date_retour_reelle IS NULL
        GROUP BY a.id_adherent
        ORDER BY a.nom, a.prenom
    ');
}
$adherents = $stmt->fetchAll();

include 'includes/header.php';
?>

<?php if ($msg): ?>
    <div class="alert alert-<?= $msg_type === 'success' ? 'success' : 'error' ?>">
        <?= $msg_type === 'success' ? '✅' : '❌' ?> <?= htmlspecialchars($msg) ?>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Adhérents (<?= count($adherents) ?>)</h2>
        <div style="display:flex;gap:8px;">
            <form method="GET" style="display:flex;gap:8px;">
                <input type="search" name="q" value="<?= htmlspecialchars($search) ?>"
                       placeholder="Rechercher…" style="width:200px;">
                <button type="submit" class="btn btn-outline btn-sm">🔍</button>
            </form>
            <a href="ajouter_adherent.php" class="btn btn-primary btn-sm">＋ Ajouter</a>
        </div>
    </div>
    <div class="table-wrap">
        <?php if (empty($adherents)): ?>
            <div class="empty-state"><div class="icon">👥</div><p>Aucun adhérent trouvé.</p></div>
        <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nom complet</th>
                    <th>Téléphone</th>
                    <th>Adresse</th>
                    <th>Inscription</th>
                    <th>Emprunts en cours</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($adherents as $a): ?>
                <tr>
                    <td class="text-muted"><?= $a['id_adherent'] ?></td>
                    <td>
                        <strong><?= htmlspecialchars($a['prenom'] . ' ' . $a['nom']) ?></strong>
                    </td>
                    <td><?= htmlspecialchars($a['telephone'] ?? '—') ?></td>
                    <td class="text-muted"><?= htmlspecialchars($a['adresse'] ?? '—') ?></td>
                    <td><?= date('d/m/Y', strtotime($a['date_inscription'])) ?></td>
                    <td>
                        <?php if ($a['nb_emprunts_cours'] > 0): ?>
                            <span class="badge badge-yellow"><?= $a['nb_emprunts_cours'] ?> en cours</span>
                        <?php else: ?>
                            <span class="badge badge-green">Aucun</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
