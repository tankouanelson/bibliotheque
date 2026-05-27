<?php
// =============================================
// includes/roles.php — Gestion des droits d'accès
// =============================================

// Définition des permissions par rôle
$PERMISSIONS = [
    'directeur' => [
        'dashboard'     => true,
        'livres'        => true,
        'ajouter_livre' => true,
        'supprimer_livre'=> true,
        'adherents'     => true,
        'ajouter_adherent'=> true,
        'emprunts'      => true,
        'enregistrer_emprunt'=> true,
        'reservations'  => true,
        'facture_pdf'   => true,
        'statistiques'  => true,
    ],
    'responsable_bibliotheque' => [
        'dashboard'     => true,
        'livres'        => true,
        'ajouter_livre' => true,
        'supprimer_livre'=> true,
        'adherents'     => true,
        'ajouter_adherent'=> true,
        'emprunts'      => true,
        'enregistrer_emprunt'=> true,
        'reservations'  => true,
        'facture_pdf'   => true,
        'statistiques'  => false,
    ],
    'bibliothecaire' => [
        'dashboard'     => true,
        'livres'        => true,
        'ajouter_livre' => true,
        'supprimer_livre'=> false,
        'adherents'     => true,
        'ajouter_adherent'=> true,
        'emprunts'      => true,
        'enregistrer_emprunt'=> true,
        'reservations'  => true,
        'facture_pdf'   => true,
        'statistiques'  => false,
    ],
    'assistant' => [
        'dashboard'     => true,
        'livres'        => true,
        'ajouter_livre' => false,
        'supprimer_livre'=> false,
        'adherents'     => true,
        'ajouter_adherent'=> false,
        'emprunts'      => true,
        'enregistrer_emprunt'=> true,
        'reservations'  => false,
        'facture_pdf'   => true,
        'statistiques'  => false,
    ],
];

// Vérifier si l'utilisateur a accès à une fonctionnalité
function canAccess(string $feature): bool {
    global $PERMISSIONS;
    $role = $_SESSION['role'] ?? 'assistant';
    return $PERMISSIONS[$role][$feature] ?? false;
}

// Bloquer l'accès si non autorisé
function requirePermission(string $feature): void {
    if (!canAccess($feature)) {
        $_SESSION['msg']      = 'Accès refusé. Vous n\'avez pas les droits nécessaires.';
        $_SESSION['msg_type'] = 'error';
        header('Location: ' . BASE_URL . '/index.php');
        exit();
    }
}

// Labels des rôles
function getRoleLabel(string $role): string {
    return match($role) {
        'directeur'               => 'Directeur',
        'responsable_bibliotheque'=> 'Responsable Bibliothèque',
        'bibliothecaire'          => 'Bibliothécaire',
        'assistant'               => 'Assistant',
        default                   => ucfirst($role)
    };
}

// Couleur du badge rôle
function getRoleColor(string $role): string {
    return match($role) {
        'directeur'               => '#8b3a1a',
        'responsable_bibliotheque'=> '#1A2E4A',
        'bibliothecaire'          => '#2a6449',
        'assistant'               => '#7d6608',
        default                   => '#555555'
    };
}
