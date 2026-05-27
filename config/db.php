<?php
// =============================================
// config/db.php - Connexion à la base de données
// =============================================

define('DB_HOST', 'localhost');
define('DB_USER', 'root');        // Modifier selon votre config
define('DB_PASS', '');            // Modifier selon votre config
define('DB_NAME', 'bibliotheque');

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    die('<div style="font-family:sans-serif;padding:2rem;background:#fee;color:#900;border:1px solid #f00;border-radius:8px;margin:2rem;">
        <strong>Erreur de connexion à la base de données</strong><br>
        Vérifiez vos paramètres dans config/db.php<br>
        <small>' . $e->getMessage() . '</small>
    </div>');
}
