<?php
// =============================================
// auth.php — Gestion de l'authentification
// =============================================

require_once __DIR__ . '/config.php'; 

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Crée l'utilisateur admin par défaut s'il n'existe pas encore.
 * Appelée automatiquement sur la page de login.
 */
function ensureAdminExists(): void {
    try {
        $pdo = getPDO();
        $stmt = $pdo->query("SELECT COUNT(*) FROM utilisateurs");
        $count = $stmt->fetchColumn();
        if ($count == 0) {
            $hash = password_hash('admin123', PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO utilisateurs (nom, password) VALUES (?, ?)");
            $stmt->execute(['admin', $hash]);
        }
    } catch (Exception $e) {
        // Ignorer si la table n'existe pas encore
    }
}

function isLoggedIn(): bool {
    return isset($_SESSION['user_id']);
}

function requireLogin(): void {
    if (!isLoggedIn()) {
        $prefix = '';
        if (basename(dirname($_SERVER['SCRIPT_NAME'])) === 'Pages') {
            $prefix = '../';
        }
        header("Location: " . $prefix . "login.php");
        exit();
    }
}

function login(string $nom, string $password): bool {
    $pdo = getPDO();
    $stmt = $pdo->prepare("SELECT id, nom, password FROM utilisateurs WHERE nom = ?");
    $stmt->execute([$nom]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_nom'] = $user['nom'];
        return true;
    }
    return false;
}

function logout(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    session_unset();
    session_destroy();
    
    $prefix = '';
    if (basename(dirname($_SERVER['SCRIPT_NAME'])) === 'Pages') {
        $prefix = '../';
    }
    header("Location: " . $prefix . "login.php");
    exit();
}

function getUser(): ?array {
    if (!isLoggedIn()) return null;
    $pdo = getPDO();
    $stmt = $pdo->prepare("SELECT id, nom FROM utilisateurs WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch();
}
