<?php
// =============================================
// livres.php - Gestion des livres
// =============================================

session_start();
define('BASE_URL', '');
require_once 'config/db.php';
require_once 'includes/session.php';

$page_title = 'Gestion des livres';

// Message de session
$msg = $_SESSION['msg'] ?? null;
$msg_type = $_SESSION['msg_type'] ?? 'success';
unset($_SESSION['msg'], $_SESSION['msg_type']);

// Filtre disponibilité
$filtre = $_GET['filtre'] ?? 'tous';
$where  = '';
if ($filtre === 'disponible') $where = 'WHERE disponible = 1';
if ($filtre === 'emprunte')   $where = 'WHERE disponible = 0';

// Recherche
$search = trim($_GET['q'] ?? '');
if ($search) {
    $where = $where ? $where . " AND (titre LIKE ? OR auteur LIKE ? OR genre LIKE ?)"
                    : "WHERE (titre LIKE ? OR auteur LIKE ? OR genre LIKE ?)";
}

$sql = "SELECT * FROM livre $where ORDER BY titre";
$stmt = $pdo->prepare($sql);
if ($search) {
    $like = "%$search%";
    $stmt->execute([$like, $like, $like]);
} else {
    $stmt->execute();
}
$livres = $stmt->fetchAll();

include 'includes/header.php';
?>

<?php if ($msg): ?>
    <div class="alert alert-<?= $msg_type === 'success' ? 'success' : 'error' ?>">
        <?= $msg_type === 'success' ? '✅' : '❌' ?> <?= htmlspecialchars($msg) ?>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Catalogue (<?= count($livres) ?> livre<?= count($livres) > 1 ? 's' : '' ?>)</h2>
        <a href="ajouter_livre.php" class="btn btn-primary btn-sm">＋ Ajouter</a>
    </div>
    <div class="card-body" style="padding-bottom:0;">
        <!-- Filtres -->
        <div style="display:flex;gap:12px;flex-wrap:wrap;align-items:center;margin-bottom:16px;">
            <div class="filters" style="margin-bottom:0;">
                <a href="livres.php?filtre=tous<?= $search ? '&q='.urlencode($search) : '' ?>"
                   class="filter-btn <?= $filtre==='tous' ? 'active' : '' ?>">Tous</a>
                <a href="livres.php?filtre=disponible<?= $search ? '&q='.urlencode($search) : '' ?>"
                   class="filter-btn <?= $filtre==='disponible' ? 'active' : '' ?>">Disponibles</a>
                <a href="livres.php?filtre=emprunte<?= $search ? '&q='.urlencode($search) : '' ?>"
                   class="filter-btn <?= $filtre==='emprunte' ? 'active' : '' ?>">Empruntés</a>
            </div>
            <form method="GET" action="livres.php" style="display:flex;gap:8px;margin-left:auto;">
                <input type="hidden" name="filtre" value="<?= htmlspecialchars($filtre) ?>">
                <input type="search" name="q" value="<?= htmlspecialchars($search) ?>"
                       placeholder="Rechercher titre, auteur, genre…" style="width:240px;">
                <button type="submit" class="btn btn-outline btn-sm">🔍</button>
            </form>
        </div>
    </div>

    <div class="table-wrap">
        <?php if (empty($livres)): ?>
            <div class="empty-state"><div class="icon">📚</div><p>Aucun livre trouvé.</p></div>
        <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Titre</th>
                    <th>Auteur</th>
                    <th>Genre</th>
                    <th>Année</th>
                    <th>Éditeur</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($livres as $l): ?>
                <tr>
                    <td class="text-muted"><?= $l['id_livre'] ?></td>
                    <td><strong><?= htmlspecialchars($l['titre']) ?></strong></td>
                    <td><?= htmlspecialchars($l['auteur']) ?></td>
                    <td><span class="badge badge-gray"><?= htmlspecialchars($l['genre'] ?? '—') ?></span></td>
                    <td><?= $l['annee'] ?? '—' ?></td>
                    <td class="text-muted"><?= htmlspecialchars($l['editeur'] ?? '—') ?></td>
                    <td>
                        <?php if ($l['disponible']): ?>
                            <span class="badge badge-green">✓ Disponible</span>
                        <?php else: ?>
                            <span class="badge badge-red">Emprunté</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="supprimer_livre.php?id=<?= $l['id_livre'] ?>"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Supprimer ce livre ?')">🗑</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
