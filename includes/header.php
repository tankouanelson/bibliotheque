<?php
// includes/header.php
require_once __DIR__ . '/roles.php';
$current_page = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?? 'KnowledgeLib' ?> — KnowledgeLib</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css">
    <style>
    /* Icônes SVG inline pour remplacer les emojis */
    .nav-icon svg { width:17px;height:17px;vertical-align:middle;fill:currentColor }
    </style>
</head>
<body>

<aside class="sidebar">
    <div class="sidebar-brand">
        <img src="<?= BASE_URL ?>/assets/logo.svg" alt="KnowledgeLib" style="height:36px;object-fit:contain">
    </div>
    <div style="padding:6px 18px 14px;border-bottom:1px solid rgba(255,255,255,.08)">
        <div class="brand-sub" style="font-size:10px;color:rgba(255,255,255,.3);letter-spacing:.08em">KEYCE Informatique · 2025/2026</div>
    </div>

    <nav class="sidebar-nav">
        <a href="<?= BASE_URL ?>/index.php" class="nav-item <?= $current_page === 'index' ? 'active' : '' ?>">
            <span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/></svg></span>
            Tableau de bord
        </a>
        <div class="nav-section">Accès public</div>
        <a href="<?= BASE_URL ?>/portail.php" class="nav-item <?= $current_page === 'portail' ? 'active' : '' ?>" target="_blank">
            <span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z"/></svg></span>
            Portail lecteur
        </a>
        <?php if(canAccess('reservations')): ?>
        <a href="<?= BASE_URL ?>/reservations.php" class="nav-item <?= $current_page === 'reservations' ? 'active' : '' ?>">
            <span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11zM7 10h5v5H7z"/></svg></span>
            Réservations
            <?php
            global $pdo;
            try {
                $nb_res = $pdo->query("SELECT COUNT(*) FROM reservation WHERE statut='en_attente'")->fetchColumn();
                if ($nb_res > 0) echo '<span style="background:var(--accent);color:#fff;border-radius:10px;padding:1px 7px;font-size:10px;margin-left:auto">'.$nb_res.'</span>';
            } catch(Exception $e) {}
            ?>
        </a>
        <?php endif; ?>
        <div class="nav-section">Catalogue</div>
        <a href="<?= BASE_URL ?>/livres.php" class="nav-item <?= $current_page === 'livres' ? 'active' : '' ?>">
            <span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M18 2H6c-1.1 0-2 .9-2 2v16c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zM6 4h5v8l-2.5-1.5L6 12V4z"/></svg></span>
            Livres
        </a>
        <?php if(canAccess('ajouter_livre')): ?>
        <a href="<?= BASE_URL ?>/ajouter_livre.php" class="nav-item <?= $current_page === 'ajouter_livre' ? 'active' : '' ?>">
            <span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg></span>
            Ajouter un livre
        </a>
        <?php endif; ?>
        <div class="nav-section">Membres</div>
        <a href="<?= BASE_URL ?>/adherents.php" class="nav-item <?= $current_page === 'adherents' ? 'active' : '' ?>">
            <span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg></span>
            Adhérents
        </a>
        <?php if(canAccess('ajouter_adherent')): ?>
        <a href="<?= BASE_URL ?>/ajouter_adherent.php" class="nav-item <?= $current_page === 'ajouter_adherent' ? 'active' : '' ?>">
            <span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg></span>
            Ajouter un adhérent
        </a>
        <?php endif; ?>
        <div class="nav-section">Emprunts</div>
        <a href="<?= BASE_URL ?>/emprunts.php" class="nav-item <?= $current_page === 'emprunts' ? 'active' : '' ?>">
            <span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M12 4V1L8 5l4 4V6c3.31 0 6 2.69 6 6 0 1.01-.25 1.97-.7 2.8l1.46 1.46C19.54 15.03 20 13.57 20 12c0-4.42-3.58-8-8-8zm0 14c-3.31 0-6-2.69-6-6 0-1.01.25-1.97.7-2.8L5.24 7.74C4.46 8.97 4 10.43 4 12c0 4.42 3.58 8 8 8v3l4-4-4-4v3z"/></svg></span>
            Emprunts en cours
        </a>
        <a href="<?= BASE_URL ?>/enregistrer_emprunt.php" class="nav-item <?= $current_page === 'enregistrer_emprunt' ? 'active' : '' ?>">
            <span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/></svg></span>
            Enregistrer un emprunt
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="user-info">
            <div class="user-avatar"><?= strtoupper(substr($_SESSION['login'] ?? 'U', 0, 1)) ?></div>
            <div>
                <div class="user-name"><?= htmlspecialchars($_SESSION['login'] ?? '') ?></div>
                <div class="user-role" style="display:inline-block;padding:2px 8px;border-radius:10px;font-size:10px;font-weight:600;color:#fff;background:<?= getRoleColor($_SESSION['role'] ?? '') ?>"><?= getRoleLabel($_SESSION['role'] ?? '') ?></div>
            </div>
        </div>
        <a href="<?= BASE_URL ?>/logout.php" class="btn-logout">Déconnexion</a>
    </div>
</aside>

<main class="main-content">
    <div class="topbar">
        <h1 class="page-title"><?= $page_title ?? '' ?></h1>
    </div>
    <div class="content-area">
