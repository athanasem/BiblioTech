<?php
require_once 'includes/auth.php';
requireLogin();
require_once 'includes/header.php';
require_once 'includes/functions.php';

// Récupérer des statistiques pour le dashboard
try {
    $pdo = getPDO();
    $totalLivres = $pdo->query("SELECT COUNT(*) FROM livres")->fetchColumn();
    $totalMembres = $pdo->query("SELECT COUNT(*) FROM membres WHERE statut='Actif'")->fetchColumn();
    $totalEmprunts = $pdo->query("SELECT COUNT(*) FROM emprunts WHERE statut='en_cours'")->fetchColumn();
    $totalAuteurs = $pdo->query("SELECT COUNT(*) FROM auteurs")->fetchColumn();
    $totalCategories = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
    $totalRetards = $pdo->query("SELECT COUNT(*) FROM emprunts WHERE statut='en_retard'")->fetchColumn();
} catch (Exception $e) {
    $totalLivres = $totalMembres = $totalEmprunts = $totalAuteurs = $totalCategories = $totalRetards = 0;
}
?>

<?php if ($flash = getFlash()): ?>
    <div class="alert <?= $flash['type']; ?>"><?= e($flash['msg']); ?></div>
<?php endif; ?>

<!-- Welcome Section -->
<div class="welcome-section animate-on-scroll">
    <h1>👋 Bienvenue sur BiblioTech</h1>
    <p>Votre système de gestion de bibliothèque intelligent. Gérez vos livres, membres, emprunts et bien plus depuis cette interface centralisée.</p>
</div>

<!-- Statistics Cards -->
<div class="stats-grid">
    <div class="stat-card animate-on-scroll delay-1">
        <div class="stat-icon">📖</div>
        <div class="stat-number counter" data-target="<?= $totalLivres ?>">0</div>
        <div class="stat-label">Livres</div>
    </div>
    <div class="stat-card animate-on-scroll delay-2">
        <div class="stat-icon">👥</div>
        <div class="stat-number counter" data-target="<?= $totalMembres ?>">0</div>
        <div class="stat-label">Membres Actifs</div>
    </div>
    <div class="stat-card animate-on-scroll delay-3">
        <div class="stat-icon">📤</div>
        <div class="stat-number counter" data-target="<?= $totalEmprunts ?>">0</div>
        <div class="stat-label">Emprunts en cours</div>
    </div>
    <div class="stat-card animate-on-scroll delay-4">
        <div class="stat-icon">⚠️</div>
        <div class="stat-number counter" data-target="<?= $totalRetards ?>">0</div>
        <div class="stat-label">Retards</div>
    </div>
</div>

<!-- Module Cards -->
<h2 class="section-title animate-on-scroll">🚀 Modules de Gestion</h2>
<div class="dashboard-grid">
    <a href="Pages/membres.php" class="card">
        <div class="card-icon">👥</div>
        <h3 class="card-title">Gestion des Membres</h3>
        <p class="card-desc">Ajouter, modifier et gérer les membres de la bibliothèque. Suivi des statuts actif/inactif.</p>
    </a>
    
    <a href="Pages/auteurs.php" class="card">
        <div class="card-icon">✍️</div>
        <h3 class="card-title">Gestion des Auteurs</h3>
        <p class="card-desc">Répertoire complet des auteurs. Ajout, modification et suppression sécurisée.</p>
    </a>
    
    <a href="Pages/categories.php" class="card">
        <div class="card-icon">📂</div>
        <h3 class="card-title">Catégories</h3>
        <p class="card-desc">Organiser les livres par catégories : Fiction, Philosophie, Histoire, et plus.</p>
    </a>
    
    <a href="Pages/livres.php" class="card">
        <div class="card-icon">📖</div>
        <h3 class="card-title">Catalogue des Livres</h3>
        <p class="card-desc">Gestion complète du catalogue. Suivi de disponibilité en temps réel.</p>
    </a>
    
    <a href="Pages/emprunts.php" class="card">
        <div class="card-icon">📤</div>
        <h3 class="card-title">Emprunts</h3>
        <p class="card-desc">Enregistrer les emprunts, suivre les dates de retour et détecter les retards.</p>
    </a>
    
    <a href="Pages/retours.php" class="card">
        <div class="card-icon">📥</div>
        <h3 class="card-title">Retours</h3>
        <p class="card-desc">Valider les retours de livres et consulter l'historique complet.</p>
    </a>
    
    <a href="Pages/rapports.php" class="card">
        <div class="card-icon">📊</div>
        <h3 class="card-title">Rapports</h3>
        <p class="card-desc">Générer des rapports instantanés sur l'état de la bibliothèque.</p>
    </a>
</div>

<!-- Developer Info Section -->
<div class="dev-info animate-on-scroll">
    <h2>💻 À propos du développeur</h2>
    <p class="dev-description">Étudiant en 3ème année de <strong>Statistiques et Informatique</strong>, je suis <strong>Data Analyst</strong> et <strong>Développeur Full Stack</strong>. Je combine expertise statistique et compétences en développement pour transformer les données en informations exploitables et créer des solutions web modernes et efficaces.</p>
    
    <div class="dev-contact-grid">
        <div class="contact-item">
            <span class="contact-icon">💼</span>
            <span class="contact-label">Statut</span>
            <span class="contact-value">Available for Freelance Projects</span>
        </div>
        <div class="contact-item">
            <span class="contact-icon">🎓</span>
            <span class="contact-label">Formation</span>
            <span class="contact-value">Statistics & Computer Science (UPBC)</span>
        </div>
    </div>

    <div class="dev-skills">
        <h3>🛠️ Compétences Techniques</h3>
        <div class="skills-grid">
            <span class="skill-tag">SPSS</span>
            <span class="skill-tag">R</span>
            <span class="skill-tag">Python</span>
            <span class="skill-tag">Statistics</span>
            <span class="skill-tag">Data Analysis</span>
            <span class="skill-tag">Power BI</span>
            <span class="skill-tag">SQL</span>
            <span class="skill-tag">MySQL</span>
            <span class="skill-tag">PHP</span>
            <span class="skill-tag">PostgreSQL</span>
            <span class="skill-tag">HTML/CSS</span>
            <span class="skill-tag">JavaScript</span>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>