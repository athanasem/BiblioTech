<?php
require_once '../includes/auth.php';
requireLogin();
require_once '../includes/header.php';
require_once '../includes/functions.php';

$membreModif = null;

// --- SUPPRESSION ---
if (isset($_GET['action']) && $_GET['action'] === 'supprimer' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    if (supprimerMembre($id)) {
        setFlash("Membre supprimé avec succès !");
    } else {
        setFlash("Impossible de supprimer (le membre a peut-être des emprunts en cours)", "error");
    }
    header("Location: membres.php");
    exit;
}

// --- CHANGEMENT STATUT ---
if (isset($_GET['action']) && $_GET['action'] === 'statut' && isset($_GET['id']) && isset($_GET['statut'])) {
    $id = (int)$_GET['id'];
    $nouveauStatut = $_GET['statut'] === 'Actif' ? 'Actif' : 'Inactif';
    if (changerStatutMembre($id, $nouveauStatut)) {
        setFlash("Statut modifié avec succès !");
    } else {
        setFlash("Erreur lors de la modification du statut.", "error");
    }
    header("Location: membres.php");
    exit;
}

// --- PREPARATION MODIFICATION ---
if (isset($_GET['action']) && $_GET['action'] === 'modifier' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $membreModif = getMembreById($id);
}

// --- TRAITEMENT DU FORMULAIRE ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = sanitize($_POST['nom']);
    $prenom = sanitize($_POST['prenom']);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);

    if (isset($_POST['id_modif']) && !empty($_POST['id_modif'])) {
        $id = (int)$_POST['id_modif'];
        if (modifierMembre($id, $nom, $prenom, $email)) {
            setFlash("Membre modifié avec succès !");
            header("Location: membres.php");
            exit;
        } else {
            setFlash("Erreur lors de la modification", "error");
        }
    } else {
        if (ajouterMembre($nom, $prenom, $email)) {
            setFlash("Membre ajouté avec succès !");
            header("Location: membres.php");
            exit;
        } else {
            setFlash("Erreur lors de l'ajout du membre (L'email est peut-être déjà utilisé)", "error");
        }
    }
}

$membres = getMembres();
?>

<div class="page-header animate-on-scroll">
    <span class="page-icon">👥</span>
    <h2>Gestion des Membres</h2>
</div>

<?php if ($flash = getFlash()): ?>
    <div class="alert <?= $flash['type']; ?>"><?= e($flash['msg']); ?></div>
<?php endif; ?>

<form method="post" class="form-ajout animate-on-scroll">
    <input type="hidden" name="id_modif" value="<?= $membreModif ? e($membreModif['id']) : '' ?>">
    
    <div class="form-group">
        <label for="nom">Nom :</label>
        <input type="text" name="nom" id="nom" value="<?= $membreModif ? e($membreModif['nom']) : '' ?>" placeholder="Nom" required>
    </div>
    
    <div class="form-group">
        <label for="prenom">Prénom :</label>
        <input type="text" name="prenom" id="prenom" value="<?= $membreModif ? e($membreModif['prenom']) : '' ?>" placeholder="Prénom" required>
    </div>

    <div class="form-group">
        <label for="email">Email :</label>
        <input type="email" name="email" id="email" value="<?= $membreModif ? e($membreModif['email']) : '' ?>" placeholder="Email" required>
    </div>
    
    <button type="submit" class="btn"><?= $membreModif ? '✏️ Modifier' : '➕ Ajouter' ?></button>
    
    <?php if ($membreModif): ?>
        <a href="membres.php" class="btn btn-danger">❌ Annuler</a>
    <?php endif; ?>
</form>

<h3 class="animate-on-scroll">📋 Liste des membres</h3>
<div class="table-responsive animate-on-scroll">
    <table>
        <thead>
            <tr>
                <th>Matricule</th><th>Nom</th><th>Prénom</th><th>Email</th><th>Statut</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($membres)): ?>
                <tr><td colspan="6" style="text-align:center;">Aucun membre enregistré</td></tr>
            <?php else: ?>
                <?php foreach ($membres as $m): ?>
                    <tr>
                        <td><code><?= e($m['matricule']); ?></code></td>
                        <td><strong><?= e($m['nom']); ?></strong></td>
                        <td><?= e($m['prenom']); ?></td>
                        <td><?= e($m['email']); ?></td>
                        <td>
                            <span class="status-badge status-<?= strtolower($m['statut']); ?>">
                                <?= e($m['statut']); ?>
                            </span>
                        </td>
                        <td>
                            <?php if($m['statut'] === 'Actif'): ?>
                                <a href="membres.php?action=statut&id=<?= e($m['id']); ?>&statut=Inactif" class="action-btn action-delete" title="Désactiver">🔴</a>
                            <?php else: ?>
                                <a href="membres.php?action=statut&id=<?= e($m['id']); ?>&statut=Actif" class="action-btn action-success" title="Activer">🟢</a>
                            <?php endif; ?>
                            
                            <a href="membres.php?action=modifier&id=<?= e($m['id']); ?>" class="action-btn action-edit">✏️</a>
                            <a href="membres.php?action=supprimer&id=<?= e($m['id']); ?>" class="action-btn action-delete" onclick="return confirm('Supprimer ce membre ?');">🗑️</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once '../includes/footer.php'; ?>
