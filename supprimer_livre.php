<?php
// =============================================
// supprimer_livre.php - Suppression d'un livre
// =============================================

session_start();
define('BASE_URL', '');
require_once 'config/db.php';
require_once 'includes/session.php';
require_once 'includes/roles.php';
requirePermission('supprimer_livre');

$id = intval($_GET['id'] ?? 0);

if ($id > 0) {
    // Vérifier si le livre est en cours d'emprunt
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM emprunt WHERE id_livre = ? AND date_retour_reelle IS NULL');
    $stmt->execute([$id]);
    $en_cours = $stmt->fetchColumn();

    if ($en_cours > 0) {
        $_SESSION['msg']      = 'Impossible de supprimer ce livre : il est actuellement emprunté.';
        $_SESSION['msg_type'] = 'error';
    } else {
        $stmt = $pdo->prepare('SELECT titre FROM livre WHERE id_livre = ?');
        $stmt->execute([$id]);
        $livre = $stmt->fetch();

        if ($livre) {
            $pdo->prepare('DELETE FROM livre WHERE id_livre = ?')->execute([$id]);
            $_SESSION['msg']      = 'Le livre "' . $livre['titre'] . '" a été supprimé.';
            $_SESSION['msg_type'] = 'success';
        } else {
            $_SESSION['msg']      = 'Livre introuvable.';
            $_SESSION['msg_type'] = 'error';
        }
    }
}

header('Location: livres.php');
exit();
