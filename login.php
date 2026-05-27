<?php
// =============================================
// login.php - Page de connexion
// =============================================

session_start();

define('BASE_URL', '');  // Laisser vide si à la racine, sinon ex: '/bibliotheque'

require_once 'config/db.php';

// Rediriger si déjà connecté
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $mdp   = $_POST['mot_de_passe'] ?? '';

    if (empty($login) || empty($mdp)) {
        $error = 'Veuillez remplir tous les champs.';
    } else {
        $stmt = $pdo->prepare('SELECT * FROM utilisateur WHERE login = ?');
        $stmt->execute([$login]);
        $user = $stmt->fetch();

        if ($user && password_verify($mdp, $user['mot_de_passe'])) {
            $_SESSION['user_id'] = $user['id_user'];
            $_SESSION['login']   = $user['login'];
            $_SESSION['role']    = $user['role'];
            header('Location: index.php');
            exit();
        } else {
            $error = 'Identifiants incorrects. Veuillez réessayer.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion — KnowledgeLib</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="login-page">
    <div class="login-box">
        <div class="login-logo">
            <img src="assets/logo.svg" alt="KnowledgeLib" style="height:56px;object-fit:contain;margin-bottom:16px">
            <p style="font-size:13px;color:var(--text-muted)">Espace Administration · KEYCE Informatique</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error">⚠️ <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="form-group">
                <label for="login">Identifiant</label>
                <input type="text" id="login" name="login"
                       value="<?= htmlspecialchars($_POST['login'] ?? '') ?>"
                       placeholder="Entrez votre login" autofocus required>
            </div>
            <div class="form-group">
                <label for="mot_de_passe">Mot de passe</label>
                <input type="password" id="mot_de_passe" name="mot_de_passe"
                       placeholder="••••••••" required>
            </div>
            <div style="margin-top:24px;">
                <button type="submit" class="btn btn-primary">Se connecter</button>
            </div>
        </form>

        <div class="login-hint" style="text-align:left">
            <strong style="display:block;margin-bottom:8px;color:var(--text)">Comptes disponibles :</strong>
            <table style="width:100%;font-size:11px;border-collapse:collapse">
                <tr style="background:var(--surface2)">
                    <th style="padding:4px 8px;text-align:left">Login</th>
                    <th style="padding:4px 8px;text-align:left">Rôle</th>
                    <th style="padding:4px 8px;text-align:left">Accès</th>
                </tr>
                <tr><td style="padding:4px 8px"><code>directeur</code></td><td>Directeur</td><td>Total</td></tr>
                <tr style="background:var(--surface2)"><td style="padding:4px 8px"><code>responsable</code></td><td>Responsable</td><td>Quasi-total</td></tr>
                <tr><td style="padding:4px 8px"><code>bibliothecaire</code></td><td>Bibliothécaire</td><td>Opérationnel</td></tr>
                <tr style="background:var(--surface2)"><td style="padding:4px 8px"><code>assistant</code></td><td>Assistant</td><td>Limité</td></tr>
            </table>
            <div style="margin-top:8px;color:var(--text-muted)">Mot de passe : <code>password</code></div>
        </div>
    </div>
</body>
</html>
