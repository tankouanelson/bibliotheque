<?php
// =============================================
// portail.php — Portail Lecteur Public v3
// Design professionnel + vraies couvertures
// Open Library Covers API (gratuit, légal)
// =============================================

define('BASE_URL', '');
require_once 'config/db.php';

// Filtres & recherche
$filtre = $_GET['filtre'] ?? 'tous';
$search = trim($_GET['q']   ?? '');
$genre  = trim($_GET['genre'] ?? '');

$params      = [];
$where_parts = [];

if ($filtre === 'disponible') $where_parts[] = 'disponible = 1';
if ($filtre === 'emprunte')   $where_parts[] = 'disponible = 0';
if ($search) {
    $where_parts[] = '(titre LIKE ? OR auteur LIKE ? OR editeur LIKE ?)';
    $like = "%$search%";
    $params = array_merge($params, [$like, $like, $like]);
}
if ($genre) {
    $where_parts[] = 'genre = ?';
    $params[] = $genre;
}

$where = $where_parts ? 'WHERE ' . implode(' AND ', $where_parts) : '';
$stmt  = $pdo->prepare("SELECT * FROM livre $where ORDER BY disponible DESC, titre ASC");
$stmt->execute($params);
$livres = $stmt->fetchAll();

$stats = $pdo->query('
    SELECT COUNT(*) AS total,
           SUM(disponible) AS disponibles,
           SUM(disponible = 0) AS empruntes
    FROM livre
')->fetch();

$genres = $pdo->query(
    'SELECT DISTINCT genre FROM livre WHERE genre IS NOT NULL AND genre != "" ORDER BY genre'
)->fetchAll(PDO::FETCH_COLUMN);

$cover_map = [
    'Le Vieux Nègre et la Médaille' => 'vieux_negre',
    'Une vie de Boy' => 'une_vie_de_boy',
    'Mission Terminée' => 'mission_terminee',
    'L\'Enfant noir' => 'enfant_noir',
    'L\'Aventure ambiguë' => 'aventure_ambigue',
    'Une si longue lettre' => 'si_longue_lettre',
    'Les bouts de bois de Dieu' => 'bouts_de_bois',
    'Allah n\'est pas obligé' => 'allah',
    'Amkoullel l\'enfant peul' => 'amkoullel',
    'Le monde s\'effondre' => 'monde_effondre',
    'Perpétue' => 'perpétue',
    'Ville Cruelle' => 'ville_cruelle',
    'Cent ans de solitude' => 'cent_ans',
    'Crime et Châtiment' => 'crime_chatiment',
    'Guerre et Paix' => 'guerre_paix',
    'Les Misérables' => 'miserables',
    'Madame Bovary' => 'madame_bovary',
    'Germinal' => 'germinal',
    'Le Père Goriot' => 'pere_goriot',
    'Le Rouge et le Noir' => 'rouge_noir',
    'L\'Étranger' => 'ettranger',
    'La Peste' => 'peste',
    'Le Petit Prince' => 'petit_prince',
    'La Nausée' => 'nausee',
    'Discours de la Méthode' => 'discours_methode',
    'Du Contrat Social' => 'contrat_social',
    'Ainsi parlait Zarathoustra' => 'ainsi_parlait',
    'Critique de la raison pure' => 'critique_raison',
    'Introduction to Algorithms' => 'algorithmes',
    'Réseaux Informatiques' => 'reseaux',
    'Introduction à la Cybersécurité' => 'cybersecurite',
    'Clean Code' => 'clean_code',
    'Design Patterns' => 'design_patterns',
    'La Bible Linux' => 'linux_bible',
    'Python Crash Course' => 'python_crash',
    'JavaScript: The Good Parts' => 'javascript',
    'PHP & MySQL Web Development' => 'php_mysql',
    'Database System Concepts' => 'database_systems',
    'Computer Networks' => 'computer_networks',
    'Les 7 habitudes des gens efficaces' => '7_habitudes',
    'L\'Intelligence émotionnelle' => 'intelligence_emot',
    'L\'Art de la Guerre' => 'art_de_la_guerre',
    'The Lean Startup' => 'lean_startup',
    'Good to Great' => 'good_great',
    'Zero to One' => 'zero_to_one',
    'Une brève histoire du temps' => 'breve_histoire',
    'De l\'origine des espèces' => 'origine_especes',
    'Cosmos' => 'cosmos',
    'Droit des Affaires' => 'droit_affaires',
    'Principes d\'Économie' => 'principes_eco',
    'Gestion de Projet' => 'gestion_projet',
];

function coverUrl(string $titre, array $map): string {
    if (!isset($map[$titre])) return '';
    $base = __DIR__ . '/assets/covers/' . $map[$titre];
    if (file_exists($base . '.jpg') && filesize($base . '.jpg') > 500) {
        return 'assets/covers/' . $map[$titre] . '.jpg';
    }
    return 'assets/covers/' . $map[$titre] . '.svg';
}

// Couleurs de fallback par genre
$genre_colors = [
    'Roman'           => ['#6b3a2a','#c4612e'],
    'Roman historique'=> ['#2a3a5a','#4a6fa5'],
    'Philosophique'   => ['#3a2a5a','#7a5ab0'],
    'Informatique'    => ['#1a3a2a','#2d8a5a'],
    'Sciences'        => ['#1a2a3a','#2a5a8a'],
    'Histoire'        => ['#3a2a1a','#8a5a2a'],
    'Poésie'          => ['#3a1a2a','#8a2a5a'],
    'Biographie'      => ['#2a3a1a','#5a8a2a'],
    'default'         => ['#2c2416','#6b5a3a'],
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Catalogue — KnowledgeLib · KEYCE Informatique</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400;1,600&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
:root {
    --ink:       #12100e;
    --cream:     #faf7f2;
    --parchment: #f2ece0;
    --border:    #e0d8c8;
    --muted:     #8a7a65;
    --accent:    #b85c2a;
    --accent2:   #e07840;
    --gold:      #c9a84c;
    --green:     #2a6449;
    --green-bg:  #e8f4ee;
    --red:       #9b2226;
    --red-bg:    #fce8e8;
    --white:     #ffffff;
    --shadow-sm: 0 2px 8px rgba(18,16,14,.08);
    --shadow-md: 0 6px 24px rgba(18,16,14,.12);
    --shadow-lg: 0 16px 48px rgba(18,16,14,.18);
    --radius:    12px;
}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth}
body{font-family:'Inter',sans-serif;background:var(--cream);color:var(--ink);min-height:100vh;overflow-x:hidden}

/* ══════════ NAV ══════════ */
.nav{
    position:fixed;top:0;left:0;right:0;z-index:200;
    background:rgba(18,16,14,.92);
    backdrop-filter:blur(16px);
    border-bottom:1px solid rgba(255,255,255,.08);
}
.nav-inner{
    max-width:1280px;margin:0 auto;
    padding:0 24px;height:60px;
    display:flex;align-items:center;justify-content:space-between;
}
.nav-brand{
    display:flex;align-items:center;gap:10px;
    text-decoration:none;
}
.nav-logo{
    width:34px;height:34px;
    background:linear-gradient(135deg,var(--accent),var(--gold));
    border-radius:8px;
    display:flex;align-items:center;justify-content:center;
    font-size:17px;
}
.nav-name{
    font-family:'Cormorant Garamond',serif;
    font-size:20px;font-weight:700;
    color:#fff;letter-spacing:.02em;
}
.nav-right{display:flex;align-items:center;gap:16px}
.live-dot{
    display:flex;align-items:center;gap:7px;
    color:rgba(255,255,255,.5);font-size:12px;
}
.pulse{
    width:7px;height:7px;background:#4ade80;
    border-radius:50%;flex-shrink:0;
    animation:pulse 2s infinite;
}
@keyframes pulse{0%,100%{opacity:1;transform:scale(1)}50%{opacity:.4;transform:scale(1.5)}}
.btn-admin{
    padding:7px 16px;border-radius:20px;
    border:1px solid rgba(255,255,255,.2);
    color:rgba(255,255,255,.7);
    font-size:12px;font-weight:500;
    text-decoration:none;
    transition:all .2s;
}
.btn-admin:hover{background:rgba(255,255,255,.1);color:#fff;border-color:rgba(255,255,255,.4)}

/* ══════════ HERO ══════════ */
.hero{
    padding-top:60px;
    min-height:520px;
    background:#12100e;
    position:relative;overflow:hidden;
    display:flex;align-items:center;
}
.hero-bg{
    position:absolute;inset:0;
    background:
        radial-gradient(ellipse 80% 60% at 20% 50%, rgba(184,92,42,.18) 0%, transparent 60%),
        radial-gradient(ellipse 60% 80% at 80% 30%, rgba(201,168,76,.1) 0%, transparent 60%),
        radial-gradient(ellipse 40% 40% at 60% 80%, rgba(42,100,73,.12) 0%, transparent 50%);
}
/* Texture grain subtile */
.hero-bg::after{
    content:'';position:absolute;inset:0;
    background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.04'/%3E%3C/svg%3E");
    opacity:.6;
}
.hero-inner{
    position:relative;z-index:1;
    max-width:1280px;margin:0 auto;
    padding:60px 24px 80px;
    display:grid;grid-template-columns:1fr auto;
    gap:48px;align-items:center;
    width:100%;
}
.hero-eyebrow{
    display:inline-flex;align-items:center;gap:8px;
    background:rgba(201,168,76,.15);
    border:1px solid rgba(201,168,76,.3);
    color:var(--gold);
    font-size:11px;font-weight:600;
    letter-spacing:.12em;text-transform:uppercase;
    padding:5px 14px;border-radius:20px;
    margin-bottom:20px;
}
.hero h1{
    font-family:'Cormorant Garamond',serif;
    font-size:clamp(36px,5vw,64px);
    font-weight:700;line-height:1.1;
    color:#fff;
}
.hero h1 em{
    font-style:italic;
    background:linear-gradient(135deg,var(--accent2),var(--gold));
    -webkit-background-clip:text;-webkit-text-fill-color:transparent;
    background-clip:text;
}
.hero-desc{
    font-size:16px;color:rgba(255,255,255,.5);
    margin-top:16px;line-height:1.7;max-width:520px;
}
.hero-stats{
    display:flex;gap:0;margin-top:40px;
    background:rgba(255,255,255,.05);
    border:1px solid rgba(255,255,255,.08);
    border-radius:14px;overflow:hidden;
    backdrop-filter:blur(8px);
    width:fit-content;
}
.hstat{
    padding:18px 28px;text-align:center;
    border-right:1px solid rgba(255,255,255,.08);
}
.hstat:last-child{border-right:none}
.hstat-val{
    font-family:'Cormorant Garamond',serif;
    font-size:34px;font-weight:700;color:#fff;
    line-height:1;
}
.hstat-val.green{color:#4ade80}
.hstat-val.amber{color:var(--gold)}
.hstat-lab{font-size:11px;color:rgba(255,255,255,.35);margin-top:4px;letter-spacing:.04em}

/* Mini book stack visuel */
.hero-books{
    display:flex;gap:-8px;
    transform:perspective(600px) rotateY(-8deg) rotateX(4deg);
}
.mini-book{
    width:52px;height:80px;border-radius:3px 6px 6px 3px;
    margin-right:-12px;
    box-shadow:3px 3px 12px rgba(0,0,0,.4);
    position:relative;
}
.mini-book::before{
    content:'';position:absolute;left:0;top:0;bottom:0;
    width:6px;background:rgba(0,0,0,.2);border-radius:3px 0 0 3px;
}

/* ══════════ TOOLBAR ══════════ */
.toolbar{
    background:var(--white);
    border-bottom:1px solid var(--border);
    position:sticky;top:60px;z-index:100;
    box-shadow:var(--shadow-sm);
}
.toolbar-inner{
    max-width:1280px;margin:0 auto;
    padding:12px 24px;
    display:flex;flex-wrap:wrap;gap:12px;
    align-items:center;justify-content:space-between;
}
.filters{display:flex;gap:6px;flex-wrap:wrap}
.fbtn{
    padding:8px 18px;border-radius:20px;
    border:1.5px solid var(--border);
    background:transparent;color:var(--muted);
    font-family:'Inter',sans-serif;
    font-size:13px;font-weight:500;
    cursor:pointer;text-decoration:none;
    transition:all .18s;white-space:nowrap;
}
.fbtn:hover{border-color:var(--accent);color:var(--accent)}
.fbtn.active{background:var(--ink);color:#fff;border-color:var(--ink)}
.fbtn.green.active{background:var(--green);border-color:var(--green)}
.search-form{display:flex;gap:8px;align-items:center}
.search-input{
    padding:9px 18px;
    border:1.5px solid var(--border);
    border-radius:20px;
    font-family:'Inter',sans-serif;
    font-size:13px;color:var(--ink);
    background:var(--parchment);
    outline:none;width:240px;
    transition:all .18s;
}
.search-input:focus{border-color:var(--accent);box-shadow:0 0 0 3px rgba(184,92,42,.1);background:#fff}
.btn-go{
    padding:9px 20px;border-radius:20px;
    background:var(--accent);color:#fff;border:none;
    font-size:13px;font-weight:600;cursor:pointer;
    transition:background .18s;
}
.btn-go:hover{background:var(--accent2)}

/* ══════════ GENRE BAR ══════════ */
.genre-bar{
    background:var(--parchment);
    border-bottom:1px solid var(--border);
    overflow-x:auto;white-space:nowrap;
    scrollbar-width:none;
}
.genre-bar::-webkit-scrollbar{display:none}
.genre-bar-inner{
    max-width:1280px;margin:0 auto;
    padding:10px 24px;display:flex;gap:8px;
}
.gchip{
    display:inline-block;padding:5px 14px;
    border-radius:20px;border:1px solid var(--border);
    background:#fff;color:var(--muted);
    font-size:12px;font-weight:500;
    text-decoration:none;white-space:nowrap;
    transition:all .15s;
}
.gchip:hover{border-color:var(--accent);color:var(--accent)}
.gchip.active{background:var(--ink);color:#fff;border-color:var(--ink)}

/* ══════════ MAIN GRID ══════════ */
.main{max-width:1280px;margin:0 auto;padding:32px 24px 60px}

.results-bar{
    display:flex;align-items:center;justify-content:space-between;
    margin-bottom:24px;flex-wrap:wrap;gap:8px;
}
.results-count{font-size:14px;color:var(--muted)}
.results-count strong{color:var(--ink);font-weight:600}
.clear-link{font-size:13px;color:var(--accent);text-decoration:none}
.clear-link:hover{text-decoration:underline}

/* ══════════ BOOK CARD ══════════ */
.grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(220px,1fr));
    gap:24px;
}

.book{
    background:#fff;border-radius:var(--radius);
    border:1px solid var(--border);
    overflow:hidden;
    box-shadow:var(--shadow-sm);
    transition:transform .25s cubic-bezier(.34,1.56,.64,1), box-shadow .25s;
    display:flex;flex-direction:column;
    cursor:default;
}
.book:hover{transform:translateY(-6px) scale(1.01);box-shadow:var(--shadow-lg)}
.book.unavailable{filter:saturate(.6)}

/* Couverture */
.book-cover{
    position:relative;height:260px;overflow:hidden;
    background:var(--parchment);
    flex-shrink:0;
}
.book-cover img{
    width:100%;height:100%;object-fit:cover;
    transition:transform .4s ease;
    display:block;
}
.book:hover .book-cover img{transform:scale(1.04)}

/* Fallback cover sans image */
.cover-fallback{
    width:100%;height:100%;
    display:flex;flex-direction:column;
    align-items:center;justify-content:center;
    padding:20px;text-align:center;
    position:relative;
}
.cover-fallback::before{
    content:'';position:absolute;
    left:0;top:0;bottom:0;width:10px;
    background:rgba(0,0,0,.25);
}
.fallback-icon{font-size:40px;margin-bottom:12px;opacity:.8}
.fallback-title{
    font-family:'Cormorant Garamond',serif;
    font-size:16px;font-weight:700;
    color:rgba(255,255,255,.95);
    line-height:1.3;
}
.fallback-author{
    font-size:11px;color:rgba(255,255,255,.6);
    margin-top:6px;
}

/* Badge statut */
.status-badge{
    position:absolute;top:12px;right:12px;
    display:flex;align-items:center;gap:5px;
    padding:5px 11px;border-radius:20px;
    font-size:11px;font-weight:700;
    backdrop-filter:blur(8px);
    border:1px solid;
}
.status-badge.avail{
    background:rgba(42,100,73,.9);
    color:#fff;border-color:rgba(74,222,128,.3);
}
.status-badge.unavail{
    background:rgba(155,34,38,.9);
    color:#fff;border-color:rgba(248,113,113,.3);
}

/* Ombre bas de cover */
.cover-shadow{
    position:absolute;bottom:0;left:0;right:0;height:60px;
    background:linear-gradient(transparent,rgba(0,0,0,.35));
}

/* Corps de la carte */
.book-body{padding:16px 18px;flex:1;display:flex;flex-direction:column}
.book-genre{
    font-size:10px;font-weight:700;
    text-transform:uppercase;letter-spacing:.1em;
    color:var(--accent);margin-bottom:8px;
}
.book-title{
    font-family:'Cormorant Garamond',serif;
    font-size:18px;font-weight:700;
    color:var(--ink);line-height:1.25;
    margin-bottom:6px;
}
.book-author{
    font-size:13px;color:var(--muted);
    display:flex;align-items:center;gap:5px;
}
.book-meta{
    display:flex;gap:8px;flex-wrap:wrap;margin-top:12px;
    padding-top:12px;border-top:1px solid var(--border);
}
.bmeta{
    font-size:11px;color:#b0a090;
    background:var(--parchment);
    padding:3px 10px;border-radius:10px;
}

/* Pied de carte */
.book-foot{
    padding:12px 18px;
    background:var(--parchment);
    border-top:1px solid var(--border);
    display:flex;align-items:center;justify-content:space-between;
}
.avail-label{font-size:13px;font-weight:600}
.avail-label.yes{color:var(--green)}
.avail-label.no {color:var(--red)}
.avail-hint{font-size:11px;color:var(--muted);margin-top:2px}

/* ══════════ SECTION COUPS DE CŒUR ══════════ */
.featured-section{
    background:var(--ink);
    padding:64px 0;margin-top:0;
}
.featured-inner{max-width:1280px;margin:0 auto;padding:0 24px}
.section-header{margin-bottom:36px}
.section-eyebrow{
    font-size:11px;font-weight:700;letter-spacing:.12em;
    text-transform:uppercase;color:var(--gold);
    margin-bottom:12px;
}
.section-title{
    font-family:'Cormorant Garamond',serif;
    font-size:clamp(28px,3vw,40px);font-weight:700;
    color:#fff;
}
.section-sub{font-size:14px;color:rgba(255,255,255,.4);margin-top:8px}

.featured-grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(160px,1fr));
    gap:20px;
}
.feat-card{
    background:rgba(255,255,255,.05);
    border:1px solid rgba(255,255,255,.08);
    border-radius:10px;overflow:hidden;
    transition:transform .2s,box-shadow .2s;
    cursor:default;
}
.feat-card:hover{transform:translateY(-4px);box-shadow:0 12px 32px rgba(0,0,0,.4)}
.feat-cover{
    height:200px;overflow:hidden;position:relative;
    background:rgba(255,255,255,.05);
}
.feat-cover img{width:100%;height:100%;object-fit:cover;display:block}
.feat-cover-fb{
    width:100%;height:100%;
    display:flex;align-items:center;justify-content:center;
    font-size:36px;
}
.feat-body{padding:12px}
.feat-title{
    font-family:'Cormorant Garamond',serif;
    font-size:14px;font-weight:700;color:#fff;
    line-height:1.3;margin-bottom:4px;
}
.feat-author{font-size:11px;color:rgba(255,255,255,.4)}
.feat-badge{
    display:inline-block;margin-top:8px;
    padding:3px 9px;border-radius:10px;
    font-size:10px;font-weight:700;
    background:rgba(201,168,76,.2);color:var(--gold);
    border:1px solid rgba(201,168,76,.3);
}

/* ══════════ EMPTY ══════════ */
.empty{text-align:center;padding:80px 24px;color:var(--muted)}
.empty-icon{font-size:56px;margin-bottom:16px}
.empty h3{font-family:'Cormorant Garamond',serif;font-size:24px;color:var(--ink);margin-bottom:8px}

/* ══════════ FOOTER ══════════ */
.footer{
    background:var(--ink);border-top:1px solid rgba(255,255,255,.06);
    padding:28px 24px;text-align:center;
    font-size:12px;color:rgba(255,255,255,.3);
}
.footer a{color:rgba(255,255,255,.5);text-decoration:none}
.footer a:hover{color:var(--gold)}

/* ══════════ RESPONSIVE ══════════ */
@media(max-width:768px){
    .hero-inner{grid-template-columns:1fr}
    .hero-books{display:none}
    .grid{grid-template-columns:repeat(auto-fill,minmax(160px,1fr));gap:16px}
    .book-cover{height:200px}
    .toolbar-inner{flex-direction:column;align-items:stretch}
    .search-input{width:100%}
}
</style>
</head>
<body>

<!-- NAV -->
<nav class="nav">
    <div class="nav-inner">
        <a href="portail.php" class="nav-brand">
            <img src="assets/logo.svg" alt="KnowledgeLib" style="height:36px;object-fit:contain">
            <span class="nav-name">KnowledgeLib</span>
        </a>
        <div class="nav-right">
            <div class="live-dot">
                <div class="pulse"></div>
                Catalogue en temps réel
            </div>
            <a href="login.php" class="btn-admin"> Espace admin</a>
        </div>
    </div>
</nav>

<!-- HERO -->
<section class="hero">
    <div class="hero-bg"></div>
    <div class="hero-inner">
        <div class="hero-left">
            <div class="hero-eyebrow"> KEYCE Informatique · Bonapriso, Douala</div>
            <h1>La bibliothèque<br><em>dans votre poche</em></h1>
            <p class="hero-desc">Consultez notre catalogue complet, vérifiez la disponibilité des livres en temps réel et planifiez votre visite depuis chez vous.</p>
            <div class="hero-stats">
                <div class="hstat">
                    <div class="hstat-val"><?= $stats['total'] ?></div>
                    <div class="hstat-lab">Livres au catalogue</div>
                </div>
                <div class="hstat">
                    <div class="hstat-val green"><?= $stats['disponibles'] ?></div>
                    <div class="hstat-lab">Disponibles</div>
                </div>
                <div class="hstat">
                    <div class="hstat-val amber"><?= $stats['empruntes'] ?></div>
                    <div class="hstat-lab">Empruntés</div>
                </div>
            </div>
        </div>
        <div class="hero-books" aria-hidden="true">
            <?php
            $spine_colors = ['#8b3a1a','#2a6449','#2a3a5a','#6b3a5a','#5a4a1a','#1a3a4a'];
            for($i=0;$i<6;$i++){
                echo '<div class="mini-book" style="background:'.$spine_colors[$i%count($spine_colors)].';height:'.rand(70,90).'px;"></div>';
            }
            ?>
        </div>
    </div>
</section>

<!-- TOOLBAR -->
<div class="toolbar">
    <div class="toolbar-inner">
        <div class="filters">
            <a href="portail.php?filtre=tous<?= $search?'&q='.urlencode($search):'' ?><?= $genre?'&genre='.urlencode($genre):'' ?>"
               class="fbtn <?= $filtre==='tous'?'active':'' ?>">
               Tous les livres (<?= $stats['total'] ?>)
            </a>
            <a href="portail.php?filtre=disponible<?= $search?'&q='.urlencode($search):'' ?><?= $genre?'&genre='.urlencode($genre):'' ?>"
               class="fbtn green <?= $filtre==='disponible'?'active':'' ?>">
               ✓ Disponibles (<?= $stats['disponibles'] ?>)
            </a>
            <a href="portail.php?filtre=emprunte<?= $search?'&q='.urlencode($search):'' ?><?= $genre?'&genre='.urlencode($genre):'' ?>"
               class="fbtn <?= $filtre==='emprunte'?'active':'' ?>">
               Empruntés (<?= $stats['empruntes'] ?>)
            </a>
        </div>
        <form class="search-form" method="GET" action="portail.php">
            <input type="hidden" name="filtre" value="<?= htmlspecialchars($filtre) ?>">
            <?php if($genre):?><input type="hidden" name="genre" value="<?= htmlspecialchars($genre) ?>"><?php endif;?>
            <input class="search-input" type="search" name="q"
                   value="<?= htmlspecialchars($search) ?>"
                   placeholder="🔍  Titre, auteur, éditeur…">
            <button class="btn-go" type="submit">Rechercher</button>
        </form>
    </div>
</div>

<!-- GENRE BAR -->
<?php if(!empty($genres)):?>
<div class="genre-bar">
    <div class="genre-bar-inner">
        <a href="portail.php?filtre=<?= urlencode($filtre) ?><?= $search?'&q='.urlencode($search):'' ?>"
           class="gchip <?= !$genre?'active':'' ?>">Tous genres</a>
        <?php foreach($genres as $g):?>
        <a href="portail.php?filtre=<?= urlencode($filtre) ?>&genre=<?= urlencode($g) ?><?= $search?'&q='.urlencode($search):'' ?>"
           class="gchip <?= $genre===$g?'active':'' ?>"><?= htmlspecialchars($g) ?></a>
        <?php endforeach;?>
    </div>
</div>
<?php endif;?>

<!-- CATALOGUE -->
<div class="main">
    <div class="results-bar">
        <div class="results-count">
            <strong><?= count($livres) ?></strong> livre<?= count($livres)>1?'s':'' ?> trouvé<?= count($livres)>1?'s':'' ?>
            <?php if($search):?> pour « <strong><?= htmlspecialchars($search) ?></strong> »<?php endif;?>
            <?php if($genre):?> · Genre : <strong><?= htmlspecialchars($genre) ?></strong><?php endif;?>
        </div>
        <?php if($filtre!=='tous'||$search||$genre):?>
        <a href="portail.php" class="clear-link">✕ Effacer les filtres</a>
        <?php endif;?>
    </div>

    <?php if(empty($livres)):?>
    <div class="empty">
        <div class="empty-icon">🔍</div>
        <h3>Aucun livre trouvé</h3>
        <p>Modifiez votre recherche ou réinitialisez les filtres.</p>
    </div>
    <?php else:?>
    <div class="grid">
        <?php foreach($livres as $l):
            $cover  = coverUrl($l['titre'], $cover_map);
            $gc     = $genre_colors[$l['genre'] ?? 'default'] ?? $genre_colors['default'];
            $avail  = (bool)$l['disponible'];
        ?>
        <div class="book <?= $avail?'':'unavailable' ?>">
            <div class="book-cover">
                <?php if($cover):?>
                    <img src="<?= $cover ?>"
                         alt=""
                         loading="lazy"
                         style="width:100%;height:100%;object-fit:cover;display:block"
                         onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                    <div class="cover-fallback"
                         style="display:none;background:linear-gradient(160deg,<?= $gc[0] ?>,<?= $gc[1] ?>)">
                        <div class="fallback-icon">📖</div>
                        <div class="fallback-title"><?= htmlspecialchars($l['titre']) ?></div>
                        <div class="fallback-author"><?= htmlspecialchars($l['auteur']) ?></div>
                    </div>
                <?php else:?>
                    <div class="cover-fallback"
                         style="background:linear-gradient(160deg,<?= $gc[0] ?>,<?= $gc[1] ?>)">
                        <div class="fallback-icon">📖</div>
                        <div class="fallback-title"><?= htmlspecialchars($l['titre']) ?></div>
                        <div class="fallback-author"><?= htmlspecialchars($l['auteur']) ?></div>
                    </div>
                <?php endif;?>
                <div class="cover-shadow"></div>
                <div class="status-badge <?= $avail?'avail':'unavail' ?>">
                    <?= $avail?'✓ Disponible':'✗ Emprunté' ?>
                </div>
            </div>
            <div class="book-body">
                <?php if($l['genre']):?>
                <div class="book-genre"><?= htmlspecialchars($l['genre']) ?></div>
                <?php endif;?>
                <div class="book-title"><?= htmlspecialchars($l['titre']) ?></div>
                <div class="book-author">✍ <?= htmlspecialchars($l['auteur']) ?></div>
                <?php if($l['editeur']||$l['annee']):?>
                <div class="book-meta">
                    <?php if($l['editeur']):?><span class="bmeta"><?= htmlspecialchars($l['editeur']) ?></span><?php endif;?>
                    <?php if($l['annee']):?><span class="bmeta"><?= $l['annee'] ?></span><?php endif;?>
                </div>
                <?php endif;?>
            </div>
            <div class="book-foot">
                <div>
                    <div class="avail-label <?= $avail?'yes':'no' ?>">
                        <?= $avail?'✓ Disponible à l\'emprunt':'✗ Non disponible' ?>
                    </div>
                    <div class="avail-hint"><?= $avail?'Venez à la bibliothèque':'Repassez ultérieurement' ?></div>
                </div>
                <a href="reserver.php?id=<?= $l['id_livre'] ?>"
                   style="display:inline-flex;align-items:center;gap:5px;padding:7px 14px;border-radius:20px;font-size:12px;font-weight:600;text-decoration:none;white-space:nowrap;<?= $avail ? 'background:#e8f5ee;color:#2a6449;border:1px solid #b7dfcb' : 'background:#fff3e8;color:#b85c2a;border:1px solid #e8c4a0' ?>">
                    <?= $avail ? 'Réserver' : 'M\'alerter' ?>
                </a>
            </div>
        </div>
        <?php endforeach;?>
    </div>
    <?php endif;?>
</div>

<!-- TOP 10 COUPS DE CŒUR -->
<?php
$top10 = [
    ['titre'=>'Le Vieux Nègre et la Médaille','auteur'=>'Ferdinand Oyono','isbn'=>'2708700324','pays'=>'Cameroun 🇨🇲','badge'=>'Classique'],
    ['titre'=>'Une vie de Boy','auteur'=>'Ferdinand Oyono','isbn'=>'2708700162','pays'=>'Cameroun 🇨🇲','badge'=>'Incontournable'],
    ['titre'=>"L'Enfant noir",'auteur'=>'Camara Laye','isbn'=>'2070368068','pays'=>'Guinée 🇬🇳','badge'=>'Bestseller'],
    ['titre'=>'Le monde s\'effondre','auteur'=>'Chinua Achebe','isbn'=>'0385474547','pays'=>'Nigeria 🇳🇬','badge'=>'Chef-d\'œuvre'],
    ['titre'=>'Une si longue lettre','auteur'=>'Mariama Bâ','isbn'=>'2708703277','pays'=>'Sénégal 🇸🇳','badge'=>'Prix Noma'],
    ['titre'=>'Mission terminée','auteur'=>'Mongo Beti','isbn'=>'2070368157','pays'=>'Cameroun 🇨🇲','badge'=>'Prix Sainte-Beuve'],
    ["L'Aventure ambiguë",'auteur'=>'Cheikh H. Kane','isbn'=>'2081212897','pays'=>'Sénégal 🇸🇳','badge'=>'Classique'],
    ['titre'=>'Allah n\'est pas obligé','auteur'=>'Ahmadou Kourouma','isbn'=>'2020418711','pays'=>'Côte d\'Ivoire 🇨🇮','badge'=>'Prix Renaudot'],
    ['titre'=>'Les bouts de bois de Dieu','auteur'=>'Ousmane Sembène','isbn'=>'2266003763','pays'=>'Sénégal 🇸🇳','badge'=>'Roman social'],
    ['titre'=>'Amkoullel l\'enfant peul','auteur'=>'Amadou Hampâté Bâ','isbn'=>'2742721630','pays'=>'Mali 🇲🇱','badge'=>'Mémoires'],
];
?>
<section class="featured-section">
    <div class="featured-inner">
        <div class="section-header">
            <div class="section-eyebrow">Sélection</div>
            <div class="section-title">Top 10 — Littérature Africaine</div>
            <div class="section-sub">Les chefs-d'œuvre incontournables du continent, à lire absolument</div>
        </div>
        <div class="featured-grid">
            <?php foreach($top10 as $i=>$b):
                $base = __DIR__ . '/assets/covers/' . $b['local'];
                $isbn_url = (file_exists($base.'.jpg') && filesize($base.'.jpg') > 500)
                    ? 'assets/covers/' . $b['local'] . '.jpg'
                    : 'assets/covers/' . $b['local'] . '.svg';
            ?>
            <div class="feat-card">
                <div class="feat-cover">
                    <img src="<?= $isbn_url ?>"
                         alt="<?= htmlspecialchars($b['titre']) ?>"
                         loading="lazy"
                         onerror="this.style.display='none';this.nextSibling.style.display='flex'">
                    <div class="feat-cover-fb" style="display:none;background:linear-gradient(160deg,<?= $spine_colors[$i%count($spine_colors)] ?>,<?= $spine_colors[($i+2)%count($spine_colors)] ?>)">📖</div>
                </div>
                <div class="feat-body">
                    <div class="feat-title"><?= htmlspecialchars($b['titre']) ?></div>
                    <div class="feat-author"><?= htmlspecialchars($b['auteur']) ?></div>
                    <div class="feat-author" style="margin-top:3px;color:rgba(255,255,255,.3)"><?= $b['pays'] ?></div>
                    <div class="feat-badge"><?= $b['badge'] ?></div>
                </div>
            </div>
            <?php endforeach;?>
        </div>
    </div>
</section>

<footer class="footer">
    <p>KnowledgeLib · KEYCE Informatique &amp; Intelligence Artificielle · Bonapriso, Douala, Cameroun</p>
    <p style="margin-top:6px">
        <a href="login.php">Accès administration</a> &nbsp;·&nbsp;
        Disponibilité mise à jour en temps réel &nbsp;·&nbsp;
        Couvertures : <a href="https://openlibrary.org" target="_blank">Open Library</a>
    </p>
</footer>

<script>
// Fallback cover builder si l'image Open Library ne charge pas
function buildFallback(titre, auteur, c1, c2) {
    return `<div class="cover-fallback" style="background:linear-gradient(160deg,${c1},${c2})">
        <div class="fallback-icon">📖</div>
        <div class="fallback-title">${titre}</div>
        <div class="fallback-author">${auteur}</div>
    </div><div class="cover-shadow"></div>`;
}
</script>
</body>
</html>
