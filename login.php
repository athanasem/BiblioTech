<?php
// =============================================
// login.php — Connexion utilisateur
// =============================================

require_once 'includes/auth.php';
require_once 'includes/functions.php';

// Créer l'utilisateur admin par défaut si nécessaire
ensureAdminExists();

// Si l'utilisateur est DÉJÀ connecté, on le redirige vers l'accueil
if (isLoggedIn()) {
    header("Location: index.php");
    exit();
}

$nom_input = 'admin';

// Si le formulaire est soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom_input = sanitize($_POST['nom']);
    $password = $_POST['password'];

    if (login($nom_input, $password)) {
        setFlash("Connexion réussie ! Bienvenue sur BiblioTech.");
        header("Location: index.php");
        exit();
    } else {
        setFlash("Nom ou mot de passe incorrect", "error");
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion — BiblioTech</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="login-wrapper">
        <div class="login-container">
            <div class="login-logo">📚</div>
            <h2>BiblioTech</h2>
            <p class="login-subtitle">Système de Gestion de Bibliothèque</p>

            <?php if ($flash = getFlash()): ?>
                <div class="alert <?= $flash['type']; ?>">
                    <?= e($flash['msg']); ?>
                </div>
            <?php endif; ?>

            <form method="post">
                <div class="form-group">
                    <label for="nom">👤 Nom d'utilisateur</label>
                    <input type="text" name="nom" id="nom" placeholder="Entrez votre nom" value="<?= e($nom_input ?? 'admin') ?>" required>
                </div>

                <div class="form-group">
                    <label for="password">🔒 Mot de passe</label>
                    <input type="password" name="password" id="password" placeholder="Entrez votre mot de passe" value="admin123" required>
                </div>

                <button type="submit" class="btn btn-login">Se connecter →</button>
            </form>

            <div class="demo-credentials">
                <div class="demo-title">🔑 Identifiants de démonstration</div>
                <p><strong>Utilisateur :</strong> admin</p>
                <p><strong>Mot de passe :</strong> admin123</p>
            </div>

            <div class="login-footer">
                <p>💼 Portfolio Project · Full Stack Development</p>
                <p>Développé par <strong>Athanase MILLOGO</strong></p>
            </div>
        </div>
    </div>
    
    <script src="assets/js/app.js"></script>
</body>
</html>