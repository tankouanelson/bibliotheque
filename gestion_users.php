<?php
// =============================================
// gestion_users.php — Gestion des utilisateurs
// Accessible : directeur + responsable_bibliotheque
// =============================================

session_start();
define('BASE_URL', '');
require_once 'config/db.php';
require_once 'includes/session.php';
require_once 'includes/roles.php';

// Seuls directeur et responsable peuvent accéder
$role = $_SESSION['role'] ?? '';
if (!in_array($role, ['directeur', 'responsable_bibliotheque'])) {
    $_SESSION['msg']      = 'Accès refusé. Cette page est réservée au Directeur et au Responsable.';
    $_SESSION['msg_type'] = 'error';
    header('Location: index.php');
    exit();
}

$page_title = 'Gestion des utilisateurs';
$msg      = $_SESSION['msg']      ?? null;
$msg_type = $_SESSION['msg_type'] ?? 'success';
unset($_SESSION['msg'], $_SESSION['msg_type']);
$errors = [];

// ── ACTION : Modifier un utilisateur ──────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // Modifier login et/ou mot de passe
    if ($action === 'modifier') {
        $id        = intval($_POST['id_user'] ?? 0);
        $new_login = trim($_POST['login']       ?? '');
        $new_pwd   = trim($_POST['mot_de_passe'] ?? '');
        $new_pwd2  = trim($_POST['mot_de_passe2']?? '');

        if (empty($new_login)) {
            $errors[] = 'Le login ne peut pas être vide.';
        }

        // Vérifier unicité du login (sauf pour l'utilisateur lui-même)
        if (empty($errors)) {
            $chk = $pdo->prepare('SELECT id_user FROM utilisateur WHERE login = ? AND id_user != ?');
            $chk->execute([$new_login, $id]);
            if ($chk->fetch()) $errors[] = 'Ce login est déjà utilisé par un autre compte.';
        }

        if (!empty($new_pwd)) {
            if (strlen($new_pwd) < 8) {
                $errors[] = 'Le mot de passe doit contenir au moins 8 caractères.';
            }
            if ($new_pwd !== $new_pwd2) {
                $errors[] = 'Les deux mots de passe ne correspondent pas.';
            }
        }

        // Le responsable ne peut pas modifier le directeur
        if ($role === 'responsable_bibliotheque') {
            $chk2 = $pdo->prepare('SELECT role FROM utilisateur WHERE id_user = ?');
            $chk2->execute([$id]);
            $target = $chk2->fetch();
            if ($target && $target['role'] === 'directeur') {
                $errors[] = 'Vous n\'avez pas les droits pour modifier le compte du Directeur.';
            }
        }

        if (empty($errors)) {
            if (!empty($new_pwd)) {
                $hash = password_hash($new_pwd, PASSWORD_DEFAULT);
                $pdo->prepare('UPDATE utilisateur SET login = ?, mot_de_passe = ? WHERE id_user = ?')
                    ->execute([$new_login, $hash, $id]);
            } else {
                $pdo->prepare('UPDATE utilisateur SET login = ? WHERE id_user = ?')
                    ->execute([$new_login, $id]);
            }
            $_SESSION['msg']      = 'Compte mis à jour avec succès.';
            $_SESSION['msg_type'] = 'success';
            header('Location: gestion_users.php');
            exit();
        }
    }

    // Réinitialiser le mot de passe
    if ($action === 'reset') {
        $id      = intval($_POST['id_user'] ?? 0);
        $new_pwd = trim($_POST['new_password'] ?? '');

        if (strlen($new_pwd) < 8) {
            $errors[] = 'Le mot de passe doit contenir au moins 8 caractères.';
        }

        if ($role === 'responsable_bibliotheque') {
            $chk2 = $pdo->prepare('SELECT role FROM utilisateur WHERE id_user = ?');
            $chk2->execute([$id]);
            $target = $chk2->fetch();
            if ($target && $target['role'] === 'directeur') {
                $errors[] = 'Vous n\'avez pas les droits pour modifier le compte du Directeur.';
            }
        }

        if (empty($errors)) {
            $hash = password_hash($new_pwd, PASSWORD_DEFAULT);
            $pdo->prepare('UPDATE utilisateur SET mot_de_passe = ? WHERE id_user = ?')
                ->execute([$hash, $id]);
            $_SESSION['msg']      = 'Mot de passe réinitialisé avec succès.';
            $_SESSION['msg_type'] = 'success';
            header('Location: gestion_users.php');
            exit();
        }
    }
}

// Charger tous les utilisateurs
$users = $pdo->query('SELECT id_user, login, role FROM utilisateur ORDER BY FIELD(role, "directeur","responsable_bibliotheque","bibliothecaire","assistant")')->fetchAll();

// Rôles disponibles selon l'utilisateur connecté
$roles_dispo = ['bibliothecaire', 'assistant'];
if ($role === 'directeur') {
    $roles_dispo = ['directeur', 'responsable_bibliotheque', 'bibliothecaire', 'assistant'];
}

include 'includes/header.php';
?>

<?php if ($msg): ?>
<div class="alert alert-<?= $msg_type === 'success' ? 'success' : 'error' ?>">
    <?= $msg_type === 'success' ? '✓' : '✗' ?> <?= htmlspecialchars($msg) ?>
</div>
<?php endif; ?>

<?php if (!empty($errors)): ?>
<div class="alert alert-error">
    ✗ <?= implode(' · ', array_map('htmlspecialchars', $errors)) ?>
</div>
<?php endif; ?>

<!-- Avertissement sécurité -->
<div style="background:#fff8e8;border:1px solid #e8d870;border-radius:10px;padding:14px 20px;margin-bottom:24px;font-size:13px;color:#7d6608;display:flex;align-items:center;gap:10px">
    <svg style="width:20px;height:20px;fill:#7d6608;flex-shrink:0" viewBox="0 0 24 24"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 10.99h7c-.53 4.12-3.28 7.79-7 8.94V12H5V6.3l7-3.11v8.8z"/></svg>
    <div>
        <strong>Zone sécurisée</strong> — Ces informations sont confidentielles. Ne partagez les identifiants qu'en personne et changez les mots de passe régulièrement.
        <?php if ($role === 'responsable_bibliotheque'): ?>
        <br><span style="color:#9b6608">En tant que Responsable, vous ne pouvez pas modifier le compte du Directeur.</span>
        <?php endif; ?>
    </div>
</div>

<!-- Liste des utilisateurs -->
<div class="card">
    <div class="card-header">
        <h2 class="card-title">Comptes utilisateurs (<?= count($users) ?>)</h2>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Login</th>
                    <th>Rôle</th>
                    <th>Permissions</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u):
                    $isDirector = $u['role'] === 'directeur';
                    $cantEdit   = ($role === 'responsable_bibliotheque' && $isDirector);
                ?>
                <tr>
                    <td class="text-muted"><?= $u['id_user'] ?></td>
                    <td>
                        <strong><?= htmlspecialchars($u['login']) ?></strong>
                        <?php if ($u['id_user'] == $_SESSION['user_id']): ?>
                            <span style="background:#e8f5ee;color:#2a6449;padding:2px 8px;border-radius:10px;font-size:10px;font-weight:600;margin-left:6px">Vous</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <span style="background:<?= getRoleColor($u['role']) ?>;color:#fff;padding:3px 10px;border-radius:10px;font-size:12px;font-weight:600">
                            <?= getRoleLabel($u['role']) ?>
                        </span>
                    </td>
                    <td>
                        <?php
                        $perms = [
                            'directeur'               => 'Accès total — tous les modules',
                            'responsable_bibliotheque'=> 'Accès quasi-total — sauf statistiques avancées',
                            'bibliothecaire'          => 'Catalogue, adhérents, emprunts, réservations',
                            'assistant'               => 'Consultation + emprunts uniquement',
                        ];
                        echo '<span class="text-muted">' . ($perms[$u['role']] ?? '—') . '</span>';
                        ?>
                    </td>
                    <td>
                        <?php if (!$cantEdit): ?>
                        <div style="display:flex;gap:6px">
                            <!-- Bouton modifier login -->
                            <button onclick="openModif(<?= $u['id_user'] ?>, '<?= htmlspecialchars($u['login']) ?>')"
                                    class="btn btn-outline btn-sm">
                                Modifier login
                            </button>
                            <!-- Bouton reset mdp -->
                            <button onclick="openReset(<?= $u['id_user'] ?>, '<?= htmlspecialchars($u['login']) ?>')"
                                    class="btn btn-danger btn-sm">
                                Réinitialiser mdp
                            </button>
                        </div>
                        <?php else: ?>
                            <span class="text-muted text-small">Non autorisé</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Tableau des permissions détaillé -->
<div class="card mt-3" style="margin-top:24px">
    <div class="card-header">
        <h2 class="card-title">Tableau des permissions</h2>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Fonctionnalité</th>
                    <th style="text-align:center">Directeur</th>
                    <th style="text-align:center">Responsable</th>
                    <th style="text-align:center">Bibliothécaire</th>
                    <th style="text-align:center">Assistant</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $features = [
                    'Tableau de bord'            => [true, true, true, true],
                    'Voir les livres'             => [true, true, true, true],
                    'Ajouter un livre'            => [true, true, true, false],
                    'Supprimer un livre'          => [true, true, false, false],
                    'Voir les adhérents'          => [true, true, true, true],
                    'Ajouter un adhérent'         => [true, true, true, false],
                    'Emprunts en cours'           => [true, true, true, true],
                    'Enregistrer un emprunt'      => [true, true, true, true],
                    'Réservations en ligne'       => [true, true, true, false],
                    'Générer reçu PDF'            => [true, true, true, true],
                    'Gestion des utilisateurs'    => [true, true, false, false],
                    'Portail lecteur public'      => [true, true, true, true],
                ];
                foreach ($features as $feat => $perms):
                ?>
                <tr>
                    <td><strong><?= $feat ?></strong></td>
                    <?php foreach ($perms as $p): ?>
                    <td style="text-align:center">
                        <?php if ($p): ?>
                            <span style="color:#2a6449;font-weight:700;font-size:16px">✓</span>
                        <?php else: ?>
                            <span style="color:#9b2226;font-weight:700;font-size:16px">✗</span>
                        <?php endif; ?>
                    </td>
                    <?php endforeach; ?>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL : Modifier login -->
<div id="modal-modif" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:1000;align-items:center;justify-content:center">
    <div style="background:#fff;border-radius:12px;padding:28px;width:100%;max-width:420px;box-shadow:0 16px 48px rgba(0,0,0,.2)">
        <h3 style="font-family:'Playfair Display',serif;font-size:18px;margin-bottom:20px;color:var(--text)">
            Modifier le login
        </h3>
        <form method="POST" action="gestion_users.php">
            <input type="hidden" name="action" value="modifier">
            <input type="hidden" name="id_user" id="modif-id">
            <div class="form-group" style="margin-bottom:16px">
                <label>Nouveau login</label>
                <input type="text" name="login" id="modif-login" required style="width:100%">
            </div>
            <div class="form-group" style="margin-bottom:16px">
                <label>Nouveau mot de passe <span style="color:var(--text-muted);font-size:11px">(laisser vide pour ne pas changer)</span></label>
                <input type="password" name="mot_de_passe" placeholder="Min. 8 caractères" style="width:100%">
            </div>
            <div class="form-group" style="margin-bottom:20px">
                <label>Confirmer le mot de passe</label>
                <input type="password" name="mot_de_passe2" placeholder="Répéter le mot de passe" style="width:100%">
            </div>
            <div style="display:flex;gap:10px">
                <button type="submit" class="btn btn-primary">Enregistrer</button>
                <button type="button" onclick="closeModals()" class="btn btn-outline">Annuler</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL : Réinitialiser mot de passe -->
<div id="modal-reset" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:1000;align-items:center;justify-content:center">
    <div style="background:#fff;border-radius:12px;padding:28px;width:100%;max-width:420px;box-shadow:0 16px 48px rgba(0,0,0,.2)">
        <h3 style="font-family:'Playfair Display',serif;font-size:18px;margin-bottom:6px;color:var(--text)">
            Réinitialiser le mot de passe
        </h3>
        <p style="font-size:13px;color:var(--text-muted);margin-bottom:20px">
            Compte : <strong id="reset-login-label"></strong>
        </p>
        <form method="POST" action="gestion_users.php">
            <input type="hidden" name="action" value="reset">
            <input type="hidden" name="id_user" id="reset-id">
            <div class="form-group" style="margin-bottom:16px">
                <label>Nouveau mot de passe <span style="color:var(--red)">*</span></label>
                <input type="password" name="new_password" placeholder="Min. 8 caractères" required style="width:100%">
            </div>
            <div style="background:var(--red-bg);border-radius:8px;padding:10px 14px;margin-bottom:20px;font-size:12px;color:var(--red)">
                Cette action est irréversible. Communiquez le nouveau mot de passe en personne.
            </div>
            <div style="display:flex;gap:10px">
                <button type="submit" class="btn btn-danger">Réinitialiser</button>
                <button type="button" onclick="closeModals()" class="btn btn-outline">Annuler</button>
            </div>
        </form>
    </div>
</div>

<script>
function openModif(id, login) {
    document.getElementById('modif-id').value = id;
    document.getElementById('modif-login').value = login;
    document.getElementById('modal-modif').style.display = 'flex';
}
function openReset(id, login) {
    document.getElementById('reset-id').value = id;
    document.getElementById('reset-login-label').textContent = login;
    document.getElementById('modal-reset').style.display = 'flex';
}
function closeModals() {
    document.getElementById('modal-modif').style.display = 'none';
    document.getElementById('modal-reset').style.display = 'none';
}
// Fermer en cliquant hors du modal
document.querySelectorAll('[id^="modal-"]').forEach(m => {
    m.addEventListener('click', e => { if (e.target === m) closeModals(); });
});
</script>

<?php include 'includes/footer.php'; ?>
