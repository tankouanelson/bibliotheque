<?php
// =============================================
// reserver.php — Réservation en ligne (public)
// Accessible SANS connexion
// =============================================

define('BASE_URL', '');
require_once 'config/db.php';

$id_livre = intval($_GET['id'] ?? 0);
$success  = false;
$errors   = [];

// Récupérer le livre
if ($id_livre) {
    $stmt = $pdo->prepare('SELECT * FROM livre WHERE id_livre = ?');
    $stmt->execute([$id_livre]);
    $livre = $stmt->fetch();
} else {
    $livre = null;
}

if (!$livre) {
    header('Location: portail.php');
    exit();
}

// Traitement formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom       = trim($_POST['nom']       ?? '');
    $prenom    = trim($_POST['prenom']    ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    $email     = trim($_POST['email']     ?? '');
    $message   = trim($_POST['message']   ?? '');

    if (empty($nom))       $errors[] = 'Le nom est obligatoire.';
    if (empty($prenom))    $errors[] = 'Le prénom est obligatoire.';
    if (empty($telephone)) $errors[] = 'Le téléphone est obligatoire.';

    if (empty($errors)) {
        $stmt = $pdo->prepare('
            INSERT INTO reservation (nom, prenom, telephone, email, id_livre, message)
            VALUES (?, ?, ?, ?, ?, ?)
        ');
        $stmt->execute([$nom, $prenom, $telephone, $email ?: null, $id_livre, $message ?: null]);
        $success = true;
    }
}

$APP_NAME = 'KnowledgeLib';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Réserver un livre — <?= $APP_NAME ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,600;0,700;1,500&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
:root{
  --ink:#12100e;--cream:#faf7f2;--parch:#f2ece0;--border:#e0d8c8;
  --muted:#8a7a65;--accent:#E8722A;--accent2:#c4501a;--gold:#c9a84c;
  --green:#2a6449;--green-bg:#e8f5ee;--red:#9b2226;--red-bg:#fce8e8;
  --navy:#1A2E4A;
}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
body{font-family:'Inter',sans-serif;background:var(--cream);color:var(--ink);min-height:100vh}

.nav{
  background:var(--navy);padding:0 28px;height:60px;
  display:flex;align-items:center;justify-content:space-between;
  position:sticky;top:0;z-index:100;
}
.nav-brand{display:flex;align-items:center;gap:10px;text-decoration:none}
.nav-logo{width:36px;height:36px}
.nav-name{
  font-family:'Cormorant Garamond',serif;font-size:20px;
  font-weight:700;color:#fff;
}
.nav-sub{font-size:10px;color:rgba(255,255,255,.4);margin-left:2px}
.btn-back{
  padding:7px 16px;border-radius:20px;
  border:1px solid rgba(255,255,255,.2);
  color:rgba(255,255,255,.6);font-size:12px;font-weight:500;
  text-decoration:none;transition:all .2s;
}
.btn-back:hover{background:rgba(255,255,255,.1);color:#fff}

.page{max-width:760px;margin:40px auto;padding:0 20px 60px}

/* Carte livre */
.livre-card{
  background:#fff;border:1px solid var(--border);border-radius:14px;
  padding:24px;display:flex;gap:20px;align-items:center;
  box-shadow:0 4px 16px rgba(18,16,14,.08);margin-bottom:32px;
}
.livre-cover{
  width:80px;height:110px;border-radius:6px;overflow:hidden;
  flex-shrink:0;background:var(--parch);
  display:flex;align-items:center;justify-content:center;font-size:32px;
}
.livre-cover img{width:100%;height:100%;object-fit:cover}
.livre-info{}
.livre-genre{font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.1em;color:var(--accent);margin-bottom:6px}
.livre-title{font-family:'Cormorant Garamond',serif;font-size:22px;font-weight:700;line-height:1.2;margin-bottom:5px}
.livre-author{font-size:13px;color:var(--muted);margin-bottom:10px}
.statut-badge{
  display:inline-flex;align-items:center;gap:6px;
  padding:5px 12px;border-radius:20px;font-size:12px;font-weight:600;
}
.statut-badge.dispo{background:var(--green-bg);color:var(--green)}
.statut-badge.na{background:var(--red-bg);color:var(--red)}

/* Alerte indisponible */
.alert-info{
  background:#fff8e8;border:1px solid #e8d870;border-radius:10px;
  padding:16px 20px;margin-bottom:24px;
  font-size:13px;color:#7d6608;line-height:1.6;
}

/* Formulaire */
.form-card{
  background:#fff;border:1px solid var(--border);border-radius:14px;
  overflow:hidden;box-shadow:0 4px 16px rgba(18,16,14,.08);
}
.form-header{
  background:var(--navy);padding:20px 28px;
  display:flex;align-items:center;gap:12px;
}
.form-header h2{
  font-family:'Cormorant Garamond',serif;font-size:20px;
  font-weight:700;color:#fff;
}
.form-header p{font-size:12px;color:rgba(255,255,255,.45);margin-top:2px}
.form-body{padding:28px}
.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:18px}
.fg{display:flex;flex-direction:column;gap:6px}
.fg.full{grid-column:1/-1}
.fg label{font-size:12px;font-weight:600;color:var(--muted)}
.fg label span{color:var(--red)}
.fg input,.fg textarea,.fg select{
  padding:10px 14px;border:1.5px solid var(--border);border-radius:8px;
  font-family:'Inter',sans-serif;font-size:14px;color:var(--ink);
  background:#fdfcfa;outline:none;transition:all .18s;
}
.fg input:focus,.fg textarea:focus{border-color:var(--accent);box-shadow:0 0 0 3px rgba(232,114,42,.1)}
.fg textarea{resize:vertical;min-height:80px}
.form-footer{
  padding:20px 28px;background:var(--parch);
  border-top:1px solid var(--border);
  display:flex;gap:12px;align-items:center;
}
.btn-submit{
  padding:12px 28px;border-radius:8px;
  background:var(--accent);color:#fff;border:none;
  font-size:14px;font-weight:600;cursor:pointer;
  transition:background .18s;display:flex;align-items:center;gap:8px;
}
.btn-submit:hover{background:var(--accent2)}
.btn-cancel{
  padding:12px 20px;border-radius:8px;
  background:transparent;border:1.5px solid var(--border);
  color:var(--muted);font-size:14px;cursor:pointer;
  text-decoration:none;
}
.form-note{font-size:11px;color:var(--muted);line-height:1.5;margin-left:auto;text-align:right}

/* Erreurs */
.alert-error{
  background:var(--red-bg);border:1px solid #f5c6c6;border-radius:8px;
  padding:12px 18px;margin-bottom:20px;font-size:13px;color:var(--red);
}

/* Succès */
.success-card{
  background:#fff;border:1px solid var(--border);border-radius:14px;
  padding:48px 32px;text-align:center;
  box-shadow:0 4px 16px rgba(18,16,14,.08);
}
.success-icon{font-size:56px;margin-bottom:20px}
.success-card h2{
  font-family:'Cormorant Garamond',serif;font-size:28px;
  font-weight:700;color:var(--ink);margin-bottom:10px;
}
.success-card p{font-size:14px;color:var(--muted);line-height:1.7;max-width:420px;margin:0 auto}
.success-ref{
  display:inline-block;margin:20px auto 0;
  background:var(--green-bg);color:var(--green);
  padding:8px 20px;border-radius:20px;font-size:13px;font-weight:600;
  border:1px solid #b7dfcb;
}
.btn-retour{
  display:inline-block;margin-top:24px;
  padding:11px 24px;border-radius:8px;
  background:var(--accent);color:#fff;
  font-size:14px;font-weight:600;text-decoration:none;
}
@media(max-width:600px){.form-grid{grid-template-columns:1fr}}
</style>
</head>
<body>

<nav class="nav">
  <a href="portail.php" class="nav-brand">
    <img src="assets/logo.svg" class="nav-logo" alt="Logo">
    <div>
      <span class="nav-name">KnowledgeLib</span>
      <div class="nav-sub">KEYCE Informatique · Douala</div>
    </div>
  </a>
  <a href="portail.php" class="btn-back">← Retour au catalogue</a>
</nav>

<div class="page">

  <!-- Info livre -->
  <div class="livre-card">
    <div class="livre-cover">
      <?php
      $covers = [
        'Le Vieux Nègre et la Médaille' => '2708700324',
        'Une vie de Boy'                => '2708700162',
        "L'Enfant noir"                 => '2070368068',
        "L'Aventure ambiguë"            => '2081212897',
        'Une si longue lettre'          => '2708703277',
        "Allah n'est pas obligé"        => '2020418711',
        "Amkoullel l'enfant peul"       => '2742721630',
        "Le monde s'effondre"           => '0385474547',
        'Algorithmes et Structures de données' => '0262033844',
      ];
      $isbn = $covers[$livre['titre']] ?? null;
      if ($isbn):
      ?>
        <img src="https://books.google.com/books/content?vid=ISBN:<?= $isbn ?>&printsec=frontcover&img=1&zoom=1"
             alt="Couverture" onerror="this.parentNode.innerHTML='📖'">
      <?php else: ?>📖<?php endif; ?>
    </div>
    <div class="livre-info">
      <?php if ($livre['genre']): ?>
        <div class="livre-genre"><?= htmlspecialchars($livre['genre']) ?></div>
      <?php endif; ?>
      <div class="livre-title"><?= htmlspecialchars($livre['titre']) ?></div>
      <div class="livre-author">✍ <?= htmlspecialchars($livre['auteur']) ?></div>
      <?php if ($livre['disponible']): ?>
        <span class="statut-badge dispo">✓ Disponible</span>
      <?php else: ?>
        <span class="statut-badge na">✗ Actuellement emprunté</span>
      <?php endif; ?>
    </div>
  </div>

  <?php if (!$livre['disponible']): ?>
  <div class="alert-info">
    ℹ️ Ce livre est <strong>actuellement emprunté</strong>. En remplissant ce formulaire, vous serez notifié(e)
    dès qu'il sera de retour et disponible à la bibliothèque.
  </div>
  <?php endif; ?>

  <?php if ($success): ?>
  <!-- SUCCÈS -->
  <div class="success-card">
    <div class="success-icon">🎉</div>
    <h2>Réservation enregistrée !</h2>
    <p>
      Votre demande de réservation pour <strong>«&nbsp;<?= htmlspecialchars($livre['titre']) ?>&nbsp;»</strong>
      a bien été reçue. Le bibliothécaire vous contactera dès que le livre sera disponible.
    </p>
    <div class="success-ref">
      📞 Un bibliothécaire vous rappellera au numéro fourni
    </div>
    <br>
    <a href="portail.php" class="btn-retour">← Retour au catalogue</a>
  </div>

  <?php else: ?>
  <!-- FORMULAIRE -->
  <?php if (!empty($errors)): ?>
  <div class="alert-error">
    ❌ <?= implode(' · ', array_map('htmlspecialchars', $errors)) ?>
  </div>
  <?php endif; ?>

  <div class="form-card">
    <div class="form-header">
      <div style="font-size:28px">📋</div>
      <div>
        <h2>Formulaire de réservation</h2>
        <p>Vos informations permettront au bibliothécaire de vous contacter</p>
      </div>
    </div>
    <div class="form-body">
      <form method="POST" action="reserver.php?id=<?= $id_livre ?>">
        <div class="form-grid">
          <div class="fg">
            <label>Nom <span>*</span></label>
            <input type="text" name="nom" value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>"
                   placeholder="Ex: Mbarga" required>
          </div>
          <div class="fg">
            <label>Prénom <span>*</span></label>
            <input type="text" name="prenom" value="<?= htmlspecialchars($_POST['prenom'] ?? '') ?>"
                   placeholder="Ex: Jean-Paul" required>
          </div>
          <div class="fg">
            <label>Téléphone <span>*</span></label>
            <input type="tel" name="telephone" value="<?= htmlspecialchars($_POST['telephone'] ?? '') ?>"
                   placeholder="Ex: 699 123 456" required>
          </div>
          <div class="fg">
            <label>Email <span style="color:var(--muted);font-weight:400">(facultatif)</span></label>
            <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                   placeholder="votre@email.com">
          </div>
          <div class="fg full">
            <label>Message <span style="color:var(--muted);font-weight:400">(facultatif)</span></label>
            <textarea name="message" placeholder="Précisez vos disponibilités ou toute information utile…"><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
          </div>
        </div>
      </form>
    </div>
    <div class="form-footer">
      <button type="submit" class="btn-submit"
              onclick="this.closest('.form-card').querySelector('form').submit()">
        📋 Envoyer la réservation
      </button>
      <a href="portail.php" class="btn-cancel">Annuler</a>
      <div class="form-note">
        Gratuit · Sans engagement<br>
        Réponse sous 24h ouvrées
      </div>
    </div>
  </div>
  <?php endif; ?>

</div>
</body>
</html>
