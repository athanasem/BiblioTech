<?php
// =============================================
// config.php — Connexion base de données (PDO)
// =============================================

define('DB_HOST',    'localhost');
define('DB_USER',    'root');
define('DB_PASS',    '');           
define('DB_NAME',    'bibliotheque_db');
define('DB_CHARSET', 'utf8mb4');

function getPDO(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            die('<div style="font-family:monospace;background:#1e1e1e;color:#ff6b6b;padding:2rem;border-radius:8px;margin:2rem;">
                <b>Erreur de connexion MySQL</b><br><br>' .
                htmlspecialchars($e->getMessage()) .
                '<br><br>→ Vérifiez que XAMPP est démarré et la base importée.
            </div>');
        }
    }
    return $pdo;
}
