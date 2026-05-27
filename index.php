<?php
// =============================================
// index.php - Tableau de bord
// =============================================

session_start();
define('BASE_URL', '');
require_once 'config/db.php';
require_once 'includes/session.php';

$page_title = 'Tableau de bord';

// Statistiques
$nb_livres     = $pdo->query('SELECT COUNT(*) FROM livre')->fetchColumn();
$nb_dispo      = $pdo->query('SELECT COUNT(*) FROM livre WHERE disponible = 1')->fetchColumn();
$nb_adherents  = $pdo->query('SELECT COUNT(*) FROM adherent')->fetchColumn();
$nb_emprunts   = $pdo->query('SELECT COUNT(*) FROM emprunt WHERE date_retour_reelle IS NULL')->fetchColumn();
$nb_retard     = $pdo->query('SELECT COUNT(*) FROM emprunt WHERE date_retour_reelle IS NULL AND date_retour_prevue < CURDATE()')->fetchColumn();

// Derniers emprunts
$stmt = $pdo->query('
    SELECT e.*, 
           CONCAT(a.prenom, " ", a.nom) AS adherent_nom,
           l.titre AS livre_titre,
           l.auteur
    FROM emprunt e
    JOIN adherent a ON e.id_adherent = a.id_adherent
    JOIN livre l    ON e.id_livre    = l.id_livre
    WHERE e.date_retour_reelle IS NULL
    ORDER BY e.date_emprunt DESC
    LIMIT 5
');
$derniers_emprunts = $stmt->fetchAll();

include 'includes/header.php';
?>

<!-- Stats -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon books"><svg style="width:22px;height:22px;fill:#8b3a1a" viewBox="0 0 24 24"><path d="M18 2H6c-1.1 0-2 .9-2 2v16c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zM6 4h5v8l-2.5-1.5L6 12V4z"/></svg></div>
        <div>
            <div class="stat-value"><?= $nb_livres ?></div>
            <div class="stat-label">Livres au catalogue</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon members"><svg style="width:22px;height:22px;fill:#2d6a4f" viewBox="0 0 24 24"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg></div>
        <div>
            <div class="stat-value"><?= $nb_adherents ?></div>
            <div class="stat-label">Adhérents inscrits</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon loans"><svg style="width:22px;height:22px;fill:#7d6608" viewBox="0 0 24 24"><path d="M12 4V1L8 5l4 4V6c3.31 0 6 2.69 6 6 0 1.01-.25 1.97-.7 2.8l1.46 1.46C19.54 15.03 20 13.57 20 12c0-4.42-3.58-8-8-8zm0 14c-3.31 0-6-2.69-6-6 0-1.01.25-1.97.7-2.8L5.24 7.74C4.46 8.97 4 10.43 4 12c0 4.42 3.58 8 8 8v3l4-4-4-4v3z"/></svg></div>
        <div>
            <div class="stat-value"><?= $nb_emprunts ?></div>
            <div class="stat-label">Emprunts en cours</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon overdue"><svg style="width:22px;height:22px;fill:#9b2226" viewBox="0 0 24 24"><path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67V7z"/></svg></div>
        <div>
            <div class="stat-value"><?= $nb_retard ?></div>
            <div class="stat-label">Retards signalés</div>
        </div>
    </div>
</div>

<!-- Résumé rapide -->
<div class="flex gap-2 mt-2" style="gap:16px;margin-bottom:24px;flex-wrap:wrap;">
    <div class="card" style="flex:1;min-width:200px;">
        <div class="card-body" style="padding:16px 20px;">
            <div class="text-muted">Livres disponibles</div>
            <div style="font-size:22px;font-weight:700;color:var(--green);margin-top:4px;"><?= $nb_dispo ?> / <?= $nb_livres ?></div>
        </div>
    </div>
    <div class="card" style="flex:1;min-width:200px;">
        <div class="card-body" style="padding:16px 20px;">
            <div class="text-muted">Livres empruntés</div>
            <div style="font-size:22px;font-weight:700;color:var(--accent);margin-top:4px;"><?= $nb_livres - $nb_dispo ?> / <?= $nb_livres ?></div>
        </div>
    </div>
    <?php if ($nb_retard > 0): ?>
    <div class="card" style="flex:1;min-width:200px;border-color:#f5c6c6;">
        <div class="card-body" style="padding:16px 20px;background:var(--red-bg);border-radius:var(--radius);">
            <div style="color:var(--red);font-size:13px;"> Livres en retard</div>
            <div style="font-size:22px;font-weight:700;color:var(--red);margin-top:4px;"><?= $nb_retard ?></div>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- Emprunts récents -->
<div class="card">
    <div class="card-header">
        <h2 class="card-title">Emprunts en cours</h2>
        <a href="emprunts.php" class="btn btn-outline btn-sm">Voir tous →</a>
    </div>
    <div class="table-wrap">
        <?php if (empty($derniers_emprunts)): ?>
            <div class="empty-state"><div class="icon"></div><p>Aucun emprunt en cours.</p></div>
        <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Adhérent</th>
                    <th>Livre</th>
                    <th>Date emprunt</th>
                    <th>Retour prévu</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($derniers_emprunts as $e): 
                    $retard = strtotime($e['date_retour_prevue']) < time();
                ?>
                <tr>
                    <td><strong><?= htmlspecialchars($e['adherent_nom']) ?></strong></td>
                    <td>
                        <?= htmlspecialchars($e['livre_titre']) ?>
                        <div class="text-muted"><?= htmlspecialchars($e['auteur']) ?></div>
                    </td>
                    <td><?= date('d/m/Y', strtotime($e['date_emprunt'])) ?></td>
                    <td><?= date('d/m/Y', strtotime($e['date_retour_prevue'])) ?></td>
                    <td>
                        <?php if ($retard): ?>
                            <span class="badge badge-red">⚠ Retard</span>
                        <?php else: ?>
                            <span class="badge badge-yellow">En cours</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

<!-- Actions rapides -->
<div class="flex mt-3" style="gap:12px;margin-top:24px;flex-wrap:wrap;">
    <a href="ajouter_livre.php" class="btn btn-primary">Ajouter un livre</a>
    <a href="ajouter_adherent.php" class="btn btn-outline">Nouvel adhérent</a>
    <a href="enregistrer_emprunt.php" class="btn btn-outline"><svg style="width:22px;height:22px;fill:#7d6608" viewBox="0 0 24 24"><path d="M12 4V1L8 5l4 4V6c3.31 0 6 2.69 6 6 0 1.01-.25 1.97-.7 2.8l1.46 1.46C19.54 15.03 20 13.57 20 12c0-4.42-3.58-8-8-8zm0 14c-3.31 0-6-2.69-6-6 0-1.01.25-1.97.7-2.8L5.24 7.74C4.46 8.97 4 10.43 4 12c0 4.42 3.58 8 8 8v3l4-4-4-4v3z"/></svg> Enregistrer un emprunt</a>
</div>

<?php include 'includes/footer.php'; ?>
