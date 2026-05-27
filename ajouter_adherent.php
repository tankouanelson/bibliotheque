<?php
// =============================================
// ajouter_adherent.php - Inscription d'un adhérent
// =============================================

session_start();
define('BASE_URL', '');
require_once 'config/db.php';
require_once 'includes/session.php';
require_once 'includes/roles.php';
requirePermission('ajouter_adherent');

$page_title = 'Ajouter un adhérent';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom       = trim($_POST['nom']       ?? '');
    $prenom    = trim($_POST['prenom']    ?? '');
    $adresse   = trim($_POST['adresse']   ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    $date_ins  = $_POST['date_inscription'] ?? date('Y-m-d');

    if (empty($nom))    $errors[] = 'Le nom est obligatoire.';
    if (empty($prenom)) $errors[] = 'Le prénom est obligatoire.';
    if ($telephone && !preg_match('/^[0-9+\s\-]{6,20}$/', $telephone)) {
        $errors[] = 'Le numéro de téléphone n\'est pas valide.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare('
            INSERT INTO adherent (nom, prenom, adresse, telephone, date_inscription)
            VALUES (?, ?, ?, ?, ?)
        ');
        $stmt->execute([$nom, $prenom, $adresse ?: null, $telephone ?: null, $date_ins]);
        $_SESSION['msg']      = $prenom . ' ' . $nom . ' a été inscrit(e) avec succès.';
        $_SESSION['msg_type'] = 'success';
        header('Location: adherents.php');
        exit();
    }
}

include 'includes/header.php';
?>

<?php if (!empty($errors)): ?>
    <div class="alert alert-error">
        ❌ <div>
            <?php foreach ($errors as $e): ?>
                <div><?= htmlspecialchars($e) ?></div>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Inscrire un nouvel adhérent</h2>
        <a href="adherents.php" class="btn btn-outline btn-sm">← Retour</a>
    </div>
    <div class="card-body">
        <form method="POST" action="ajouter_adherent.php">
            <div class="form-grid">
                <div class="form-group">
                    <label for="nom">Nom <span style="color:var(--red)">*</span></label>
                    <input type="text" id="nom" name="nom"
                           value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>"
                           placeholder="Ex: Mbarga" required>
                </div>
                <div class="form-group">
                    <label for="prenom">Prénom <span style="color:var(--red)">*</span></label>
                    <input type="text" id="prenom" name="prenom"
                           value="<?= htmlspecialchars($_POST['prenom'] ?? '') ?>"
                           placeholder="Ex: Jean-Paul" required>
                </div>
                <div class="form-group">
                    <label for="telephone">Téléphone</label>
                    <input type="tel" id="telephone" name="telephone"
                           value="<?= htmlspecialchars($_POST['telephone'] ?? '') ?>"
                           placeholder="Ex: 699 123 456">
                </div>
                <div class="form-group">
                    <label for="date_inscription">Date d'inscription</label>
                    <input type="date" id="date_inscription" name="date_inscription"
                           value="<?= htmlspecialchars($_POST['date_inscription'] ?? date('Y-m-d')) ?>">
                </div>
                <div class="form-group full-width">
                    <label for="adresse">Adresse</label>
                    <input type="text" id="adresse" name="adresse"
                           value="<?= htmlspecialchars($_POST['adresse'] ?? '') ?>"
                           placeholder="Ex: Akwa, Douala">
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">👤 Inscrire l'adhérent</button>
                <a href="adherents.php" class="btn btn-outline">Annuler</a>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
