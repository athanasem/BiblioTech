<?php
require_once '../includes/auth.php';
requireLogin();
require_once '../includes/header.php';
require_once '../includes/functions.php';

// Action de sauvegarde du rapport
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['sauvegarder'])) {
    $titre = "Rapport du " . date('d/m/Y H:i');
    
    // Contenu statique pour l'instant (on pourrait le générer dynamiquement)
    $pdo = getPDO();
    $totalLivres = $pdo->query("SELECT COUNT(*) FROM livres")->fetchColumn();
    $totalMembres = $pdo->query("SELECT COUNT(*) FROM membres")->fetchColumn();
    $totalEmprunts = $pdo->query("SELECT COUNT(*) FROM emprunts WHERE statut='en_cours'")->fetchColumn();
    
    $contenu = "Livres au catalogue : $totalLivres \n";
    $contenu .= "Membres inscrits : $totalMembres \n";
    $contenu .= "Emprunts en cours : $totalEmprunts \n";

    if (sauvegarderRapport($titre, $contenu)) {
        setFlash("Rapport généré et sauvegardé avec succès !");
    } else {
        setFlash("Erreur lors de la sauvegarde du rapport.", "error");
    }
    header("Location: rapports.php");
    exit;
}

$rapports = getRapports();
?>

<div class="page-header animate-on-scroll">
    <span class="page-icon">📊</span>
    <h2>Rapports et Statistiques</h2>
</div>

<?php if ($flash = getFlash()): ?>
    <div class="alert <?= $flash['type']; ?>"><?= e($flash['msg']); ?></div>
<?php endif; ?>

<div class="dashboard-grid animate-on-scroll">
    <div class="card" style="text-align: center;">
        <div class="card-icon" style="margin: 0 auto 20px;">📉</div>
        <h3 class="card-title">Générer un nouveau rapport</h3>
        <p class="card-desc" style="margin-bottom: 20px;">Compilez les statistiques actuelles de la bibliothèque (livres, membres, emprunts) et archivez-les.</p>
        <form method="post">
            <input type="hidden" name="sauvegarder" value="1">
            <button type="submit" class="btn">Générer et Sauvegarder</button>
        </form>
    </div>
</div>

<h3 class="animate-on-scroll">🗄️ Archives des rapports</h3>
<div class="table-responsive animate-on-scroll">
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Titre</th>
                <th>Contenu (Aperçu)</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($rapports)): ?>
                <tr><td colspan="3" style="text-align:center;">Aucun rapport archivé</td></tr>
            <?php else: ?>
                <?php foreach ($rapports as $r): ?>
                    <tr>
                        <td><strong><?= date('d/m/Y à H:i', strtotime($r['date_creation'])); ?></strong></td>
                        <td><?= e($r['titre']); ?></td>
                        <td><pre style="margin:0; font-family:inherit; font-size: 0.9em; color: var(--text-muted);"><?= e($r['contenu']); ?></pre></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once '../includes/footer.php'; ?>
