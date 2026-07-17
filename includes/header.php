<?php
// Déterminer le préfixe pour les liens selon le dossier actuel
$prefix = '';
$prefix_js = '';
if (basename(dirname($_SERVER['SCRIPT_NAME'])) === 'Pages') {
    $prefix = '../';
    $prefix_js = '../';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BiblioTech — Système de Gestion de Bibliothèque</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= $prefix ?>assets/css/style.css">
</head>
<body>
    <nav class="main-nav">
        <a href="<?= $prefix ?>index.php" class="nav-logo">📚 BiblioTech</a>
        
        <button class="nav-toggle" aria-label="Menu" id="nav-toggle">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <div class="nav-links" id="nav-links">
            <a href="<?= $prefix ?>Pages/membres.php">👥 Membres</a>
            <a href="<?= $prefix ?>Pages/auteurs.php">✍️ Auteurs</a>
            <a href="<?= $prefix ?>Pages/categories.php">📂 Catégories</a>
            <a href="<?= $prefix ?>Pages/livres.php">📖 Livres</a>
            <a href="<?= $prefix ?>Pages/emprunts.php">📤 Emprunts</a>
            <a href="<?= $prefix ?>Pages/retours.php">📥 Retours</a>
            <a href="<?= $prefix ?>Pages/rapports.php">📊 Rapports</a>
            <a href="<?= $prefix ?>logout.php" class="btn-logout">🚪 Déconnexion</a>
        </div>
    </nav>
    <div class="container">
