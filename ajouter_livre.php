<?php
// =============================================
// ajouter_livre.php - Formulaire ajout livre
// =============================================

session_start();
define('BASE_URL', '');
require_once 'config/db.php';
require_once 'includes/session.php';
require_once 'includes/roles.php';
requirePermission('ajouter_livre');

$page_title = 'Ajouter un livre';
$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre   = trim($_POST['titre']   ?? '');
    $auteur  = trim($_POST['auteur']  ?? '');
    $editeur = trim($_POST['editeur'] ?? '');
    $genre   = trim($_POST['genre']   ?? '');
    $annee   = trim($_POST['annee']   ?? '');

    if (empty($titre))  $errors[] = 'Le titre est obligatoire.';
    if (empty($auteur)) $errors[] = 'L\'auteur est obligatoire.';
    if ($annee && (!is_numeric($annee) || $annee < 1000 || $annee > date('Y'))) {
        $errors[] = 'L\'année doit être valide.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare('
            INSERT INTO livre (titre, auteur, editeur, genre, annee, disponible)
            VALUES (?, ?, ?, ?, ?, 1)
        ');
        $stmt->execute([$titre, $auteur, $editeur ?: null, $genre ?: null, $annee ?: null]);
        $_SESSION['msg']      = 'Le livre "' . $titre . '" a été ajouté avec succès.';
        $_SESSION['msg_type'] = 'success';
        header('Location: livres.php');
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
        <h2 class="card-title">Nouveau livre</h2>
        <a href="livres.php" class="btn btn-outline btn-sm">← Retour</a>
    </div>
    <div class="card-body">
        <form method="POST" action="ajouter_livre.php">
            <div class="form-grid">
                <div class="form-group full-width">
                    <label for="titre">Titre <span style="color:var(--red)">*</span></label>
                    <input type="text" id="titre" name="titre"
                           value="<?= htmlspecialchars($_POST['titre'] ?? '') ?>"
                           placeholder="Ex: Le Vieux Nègre et la Médaille" required>
                </div>
                <div class="form-group">
                    <label for="auteur">Auteur <span style="color:var(--red)">*</span></label>
                    <input type="text" id="auteur" name="auteur"
                           value="<?= htmlspecialchars($_POST['auteur'] ?? '') ?>"
                           placeholder="Ex: Ferdinand Oyono" required>
                </div>
                <div class="form-group">
                    <label for="editeur">Éditeur</label>
                    <input type="text" id="editeur" name="editeur"
                           value="<?= htmlspecialchars($_POST['editeur'] ?? '') ?>"
                           placeholder="Ex: Julliard">
                </div>
                <div class="form-group">
                    <label for="genre">Genre</label>
                    <select id="genre" name="genre">
                        <option value="">— Sélectionner —</option>
                        <?php
                        $genres = ['Roman','Roman historique','Philosophique','Informatique','Sciences','Histoire','Poésie','Biographie','Jeunesse','Autre'];
                        foreach ($genres as $g):
                            $sel = (($_POST['genre'] ?? '') === $g) ? 'selected' : '';
                        ?>
                            <option value="<?= $g ?>" <?= $sel ?>><?= $g ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="annee">Année de publication</label>
                    <input type="number" id="annee" name="annee"
                           value="<?= htmlspecialchars($_POST['annee'] ?? '') ?>"
                           placeholder="Ex: 1956" min="1000" max="<?= date('Y') ?>">
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">📖 Enregistrer le livre</button>
                <a href="livres.php" class="btn btn-outline">Annuler</a>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
