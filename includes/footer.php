</div><!-- /.container -->
    
    <footer>
        <div class="footer-grid">
            <div class="footer-section">
                <h4>📚 BiblioTech</h4>
                <p>Système de gestion de bibliothèque moderne développé en PHP/MySQL. Ce projet démontre la maîtrise du développement web Full Stack, de la conception de bases de données relationnelles et de la création d'interfaces utilisateur professionnelles.</p>
            </div>
            
            <div class="footer-section">
                <h4>Liens Rapides</h4>
                <ul class="footer-links">
                    <?php
                    $fp = '';
                    if (basename(dirname($_SERVER['SCRIPT_NAME'])) === 'Pages') {
                        $fp = '../';
                    }
                    ?>
                    <li><a href="<?= $fp ?>Pages/membres.php">Gestion des Membres</a></li>
                    <li><a href="<?= $fp ?>Pages/livres.php">Catalogue des Livres</a></li>
                    <li><a href="<?= $fp ?>Pages/emprunts.php">Suivi des Emprunts</a></li>
                    <li><a href="<?= $fp ?>Pages/rapports.php">Rapports & Statistiques</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h4>À Propos du Développeur</h4>
                <div class="footer-contact">
                    <div class="contact-item">
                        <span class="contact-icon">💼</span>
                        <span class="contact-link">Available for Freelance Projects</span>
                    </div>
                    <div class="contact-item">
                        <span class="contact-icon">🌐</span>
                        <span class="contact-link">Contact via Professional Platforms</span>
                    </div>
                </div>
                <div class="footer-dev">
                    <p>Développé par <strong>Athanase MILLOGO</strong></p>
                    <p class="text-sm">Data Analyst & Full Stack Developer</p>
                </div>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; <?= date('Y'); ?> BiblioTech — Portfolio Project | Developed by Athanase MILLOGO</p>
        </div>
    </footer>
    
    <?php
    $prefix_js = '';
    if (basename(dirname($_SERVER['SCRIPT_NAME'])) === 'Pages') {
        $prefix_js = '../';
    }
    ?>
    <!-- Chargement du JavaScript -->
    <script src="<?= $prefix_js ?>assets/js/app.js"></script>

</body>
</html>