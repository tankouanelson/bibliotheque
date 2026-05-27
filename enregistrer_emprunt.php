<?php
// =============================================
// enregistrer_emprunt.php - Enregistrer un emprunt
// =============================================

session_start();
define('BASE_URL', '');
require_once 'config/db.php';
require_once 'includes/session.php';

$page_title = 'Enregistrer un emprunt';
$errors  = [];
$success = false;

// Charger données pour les selects
$adherents = $pdo->query('SELECT id_adherent, nom, prenom FROM adherent ORDER BY nom, prenom')->fetchAll();
$livres_dispo = $pdo->query('SELECT id_livre, titre, auteur FROM livre WHERE disponible = 1 ORDER BY titre')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_adherent      = intval($_POST['id_adherent']      ?? 0);
    $id_livre         = intval($_POST['id_livre']         ?? 0);
    $date_emprunt     = $_POST['date_emprunt']     ?? date('Y-m-d');
    $date_retour_prev = $_POST['date_retour_prevue'] ?? '';

    if (!$id_adherent)      $errors[] = 'Veuillez sélectionner un adhérent.';
    if (!$id_livre)         $errors[] = 'Veuillez sélectionner un livre disponible.';
    if (empty($date_emprunt))     $errors[] = 'La date d\'emprunt est obligatoire.';
    if (empty($date_retour_prev)) $errors[] = 'La date de retour prévue est obligatoire.';
    if (!empty($date_emprunt) && !empty($date_retour_prev)) {
        if (strtotime($date_retour_prev) <= strtotime($date_emprunt)) {
            $errors[] = 'La date de retour doit être postérieure à la date d\'emprunt.';
        }
    }

    // Vérifier que le livre est toujours disponible (double check)
    if ($id_livre) {
        $chk = $pdo->prepare('SELECT disponible FROM livre WHERE id_livre = ?');
        $chk->execute([$id_livre]);
        $livre_row = $chk->fetch();
        if (!$livre_row || !$livre_row['disponible']) {
            $errors[] = 'Ce livre n\'est plus disponible.';
        }
    }

    if (empty($errors)) {
        // Insérer l'emprunt
        $stmt = $pdo->prepare('
            INSERT INTO emprunt (id_adherent, id_livre, date_emprunt, date_retour_prevue)
            VALUES (?, ?, ?, ?)
        ');
        $stmt->execute([$id_adherent, $id_livre, $date_emprunt, $date_retour_prev]);

        // Marquer le livre comme non disponible
        $pdo->prepare('UPDATE livre SET disponible = 0 WHERE id_livre = ?')->execute([$id_livre]);

        $nouvel_id = $pdo->lastInsertId();
        $_SESSION['msg']      = 'Emprunt enregistré avec succès. Téléchargez le reçu ci-dessous.';
        $_SESSION['msg_type'] = 'success';
        $_SESSION['new_emprunt_id'] = $nouvel_id;
        header('Location: emprunts.php?nouveau=' . $nouvel_id);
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

<?php if (empty($livres_dispo)): ?>
    <div class="alert alert-warning">
        ⚠️ Aucun livre disponible à l'emprunt pour le moment.
        <a href="livres.php" style="color:inherit;font-weight:600;margin-left:8px;">Voir les livres →</a>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Nouvel emprunt</h2>
        <a href="emprunts.php" class="btn btn-outline btn-sm">← Retour</a>
    </div>
    <div class="card-body">
        <form method="POST" action="enregistrer_emprunt.php">
            <div class="form-grid">
                <div class="form-group">
                    <label for="id_adherent">Adhérent <span style="color:var(--red)">*</span></label>
                    <select id="id_adherent" name="id_adherent" required>
                        <option value="">— Sélectionner un adhérent —</option>
                        <?php foreach ($adherents as $a): 
                            $sel = (intval($_POST['id_adherent'] ?? 0) === $a['id_adherent']) ? 'selected' : '';
                        ?>
                            <option value="<?= $a['id_adherent'] ?>" <?= $sel ?>>
                                <?= htmlspecialchars($a['prenom'] . ' ' . $a['nom']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="id_livre">Livre disponible <span style="color:var(--red)">*</span></label>
                    <select id="id_livre" name="id_livre" required <?= empty($livres_dispo) ? 'disabled' : '' ?>>
                        <option value="">— Sélectionner un livre —</option>
                        <?php foreach ($livres_dispo as $l): 
                            $sel = (intval($_POST['id_livre'] ?? 0) === $l['id_livre']) ? 'selected' : '';
                        ?>
                            <option value="<?= $l['id_livre'] ?>" <?= $sel ?>>
                                <?= htmlspecialchars($l['titre']) ?> — <?= htmlspecialchars($l['auteur']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="date_emprunt">Date d'emprunt <span style="color:var(--red)">*</span></label>
                    <input type="date" id="date_emprunt" name="date_emprunt"
                           value="<?= htmlspecialchars($_POST['date_emprunt'] ?? date('Y-m-d')) ?>" required>
                </div>

                <div class="form-group">
                    <label for="date_retour_prevue">Date de retour prévue <span style="color:var(--red)">*</span></label>
                    <input type="date" id="date_retour_prevue" name="date_retour_prevue"
                           value="<?= htmlspecialchars($_POST['date_retour_prevue'] ?? date('Y-m-d', strtotime('+14 days'))) ?>"
                           required>
                </div>
            </div>

            <div style="margin-top:16px;padding:14px;background:var(--surface2);border-radius:8px;font-size:13px;color:var(--text-muted);">
                ℹ️ La durée d'emprunt standard est de <strong>14 jours</strong>. Le livre sera automatiquement marqué comme emprunté.
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary" <?= empty($livres_dispo) ? 'disabled' : '' ?>>
                    🔄 Enregistrer l'emprunt
                </button>
                <a href="emprunts.php" class="btn btn-outline">Annuler</a>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
