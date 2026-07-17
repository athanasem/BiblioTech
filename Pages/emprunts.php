<?php
require_once '../includes/auth.php';
requireLogin();
require_once '../includes/header.php';
require_once '../includes/functions.php';

// --- TRAITEMENT DU FORMULAIRE D'EMPRUNT ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['emprunter'])) {
    $livre_id = (int)$_POST['livre_id'];
    $membre_id = (int)$_POST['membre_id'];
    $date_retour = $_POST['date_retour'];

    if (emprunterLivre($livre_id, $membre_id, $date_retour)) {
        setFlash("Emprunt enregistré avec succès !");
        header("Location: emprunts.php");
        exit;
    } else {
        setFlash("Erreur lors de l'emprunt. Vérifiez que le membre est actif.", "error");
    }
}

// --- ACTION DE RETOUR RAPIDE ---
if (isset($_GET['action']) && $_GET['action'] === 'retourner' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    if (retournerLivre($id)) {
        setFlash("Le livre a été retourné avec succès !");
    } else {
        setFlash("Erreur lors du retour du livre.", "error");
    }
    header("Location: emprunts.php");
    exit;
}

$filtre = $_GET['filtre'] ?? 'tous';
if ($filtre === 'en_cours') {
    $emprunts = getEmprunts('en_cours');
} elseif ($filtre === 'en_retard') {
    $emprunts = getEmprunts('en_retard');
} else {
    $emprunts = getAllEmprunts(); // Contient tous les statuts
}

// Récupérer les livres disponibles
$pdo = getPDO();
$livresDispo = $pdo->query("SELECT id, titre FROM livres WHERE statut = 'disponible' ORDER BY titre")->fetchAll();
// Récupérer les membres actifs
$membresActifs = $pdo->query("SELECT id, nom, prenom, matricule FROM membres WHERE statut = 'Actif' ORDER BY nom")->fetchAll();
?>

<div class="page-header animate-on-scroll">
    <span class="page-icon">📤</span>
    <h2>Gestion des Emprunts</h2>
</div>

<?php if ($flash = getFlash()): ?>
    <div class="alert <?= $flash['type']; ?>"><?= e($flash['msg']); ?></div>
<?php endif; ?>

<form method="post" class="form-ajout animate-on-scroll">
    <input type="hidden" name="emprunter" value="1">
    
    <div class="form-group">
        <label for="livre_id">Livre :</label>
        <select name="livre_id" id="livre_id" required>
            <option value="">-- Choisir un livre disponible --</option>
            <?php foreach ($livresDispo as $l): ?>
                <option value="<?= e($l['id']); ?>"><?= e($l['titre']); ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    
    <div class="form-group">
        <label for="membre_id">Membre :</label>
        <select name="membre_id" id="membre_id" required>
            <option value="">-- Choisir un membre --</option>
            <?php foreach ($membresActifs as $m): ?>
                <option value="<?= e($m['id']); ?>">
                    <?= e($m['nom']); ?> <?= e($m['prenom']); ?> (<?= e($m['matricule']); ?>)
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group">
        <label for="date_retour">Date de retour prévue :</label>
        <!-- Date minimum = aujourd'hui + 1 jour -->
        <input type="date" name="date_retour" id="date_retour" min="<?= date('Y-m-d', strtotime('+1 day')); ?>" required>
    </div>
    
    <button type="submit" class="btn">➕ Enregistrer l'emprunt</button>
</form>

<div style="margin-bottom: 20px; display: flex; gap: 10px;" class="animate-on-scroll">
    <a href="emprunts.php?filtre=tous" class="btn <?= $filtre === 'tous' ? 'btn-purple' : '' ?>" style="<?= $filtre !== 'tous' ? 'background: rgba(255,255,255,0.1);' : '' ?>">Tous</a>
    <a href="emprunts.php?filtre=en_cours" class="btn <?= $filtre === 'en_cours' ? 'btn-purple' : '' ?>" style="<?= $filtre !== 'en_cours' ? 'background: rgba(255,255,255,0.1);' : '' ?>">En cours</a>
    <a href="emprunts.php?filtre=en_retard" class="btn btn-danger" style="<?= $filtre !== 'en_retard' ? 'background: rgba(239, 68, 68, 0.2);' : '' ?>">En retard</a>
</div>

<div class="table-responsive animate-on-scroll">
    <table>
        <thead>
            <tr>
                <th>Livre</th><th>Membre</th><th>Emprunté le</th><th>Retour prévu</th><th>Statut</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($emprunts)): ?>
                <tr><td colspan="6" style="text-align:center;">Aucun emprunt trouvé</td></tr>
            <?php else: ?>
                <?php foreach ($emprunts as $e): ?>
                    <tr>
                        <td><strong><?= e($e['titre']); ?></strong></td>
                        <td><?= e($e['nom']); ?> <?= e($e['prenom']); ?></td>
                        <td><?= date('d/m/Y', strtotime($e['date_emprunt'])); ?></td>
                        <td>
                            <strong style="color: <?= $e['statut'] === 'en_retard' ? '#ef4444' : 'inherit' ?>">
                                <?= date('d/m/Y', strtotime($e['date_retour'])); ?>
                            </strong>
                        </td>
                        <td>
                            <?php
                            $badgeClass = '';
                            if ($e['statut'] === 'en_cours') $badgeClass = 'status-actif';
                            if ($e['statut'] === 'en_retard') $badgeClass = 'status-retard';
                            if ($e['statut'] === 'rendu') $badgeClass = 'status-inactif';
                            ?>
                            <span class="status-badge <?= $badgeClass ?>">
                                <?= ucfirst(str_replace('_', ' ', e($e['statut']))); ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($e['statut'] !== 'rendu'): ?>
                                <a href="emprunts.php?action=retourner&id=<?= e($e['id']); ?>" class="action-btn action-success" onclick="return confirm('Confirmer le retour de ce livre ?');">📥 Retourner</a>
                            <?php else: ?>
                                <span class="text-muted text-sm">Terminé</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once '../includes/footer.php'; ?>
