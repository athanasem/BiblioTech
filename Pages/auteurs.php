<?php
require_once '../includes/auth.php';
requireLogin();
require_once '../includes/header.php';
require_once '../includes/functions.php';

$auteurModif = null; // Sert à savoir si on modifie ou on ajoute

// --- SUPPRESSION ---
if (isset($_GET['action']) && $_GET['action'] === 'supprimer' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    if (supprimerAuteur($id)) {
        setFlash("Auteur supprimé avec succès !");
    } else {
        setFlash("Impossible de supprimer (cet auteur est lié à des livres)", "error");
    }
    header("Location: auteurs.php");
    exit;
}

// --- PREPARATION MODIFICATION ---
if (isset($_GET['action']) && $_GET['action'] === 'modifier' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $auteurModif = getAuteurById($id);
}

// --- TRAITEMENT DU FORMULAIRE ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = sanitize($_POST['nom']);
    $prenom = sanitize($_POST['prenom']);

    if (isset($_POST['id_modif']) && !empty($_POST['id_modif'])) {
        $id = (int)$_POST['id_modif'];
        if (modifierAuteur($id, $nom, $prenom)) {
            setFlash("Auteur modifié avec succès !");
            header("Location: auteurs.php");
            exit;
        } else {
            setFlash("Erreur lors de la modification", "error");
        }
    } else {
        if (ajouterAuteur($nom, $prenom)) {
            setFlash("Auteur ajouté avec succès !");
            header("Location: auteurs.php");
            exit;
        } else {
            setFlash("Erreur lors de l'ajout de l'auteur", "error");
        }
    }
}

$auteurs = getAuteurs();
?>

<div class="page-header animate-on-scroll">
    <span class="page-icon">✍️</span>
    <h2>Gestion des Auteurs</h2>
</div>

<?php if ($flash = getFlash()): ?>
    <div class="alert <?= $flash['type']; ?>"><?= e($flash['msg']); ?></div>
<?php endif; ?>

<form method="post" class="form-ajout animate-on-scroll">
    <!-- Champ caché pour savoir si c'est une modification -->
    <input type="hidden" name="id_modif" value="<?= $auteurModif ? e($auteurModif['id']) : '' ?>">
    
    <div class="form-group">
        <label for="nom">Nom :</label>
        <input type="text" name="nom" id="nom" value="<?= $auteurModif ? e($auteurModif['nom']) : '' ?>" placeholder="Nom de l'auteur" required>
    </div>
    
    <div class="form-group">
        <label for="prenom">Prénom :</label>
        <input type="text" name="prenom" id="prenom" value="<?= $auteurModif ? e($auteurModif['prenom']) : '' ?>" placeholder="Prénom de l'auteur" required>
    </div>
    
    <button type="submit" class="btn"><?= $auteurModif ? '✏️ Modifier' : '➕ Ajouter' ?></button>
    
    <?php if ($auteurModif): ?>
        <a href="auteurs.php" class="btn btn-danger">❌ Annuler</a>
    <?php endif; ?>
</form>

<h3 class="animate-on-scroll">📋 Liste des auteurs</h3>
<div class="table-responsive animate-on-scroll">
    <table>
        <thead>
            <tr>
                <th>ID</th><th>Nom</th><th>Prénom</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($auteurs)): ?>
                <tr><td colspan="4" style="text-align:center;">Aucun auteur enregistré</td></tr>
            <?php else: ?>
                <?php foreach ($auteurs as $a): ?>
                    <tr>
                        <td><?= e($a['id']); ?></td>
                        <td><strong><?= e($a['nom']); ?></strong></td>
                        <td><?= e($a['prenom']); ?></td>
                        <td>
                            <a href="auteurs.php?action=modifier&id=<?= e($a['id']); ?>" class="action-btn action-edit">✏️ Modifier</a>
                            <a href="auteurs.php?action=supprimer&id=<?= e($a['id']); ?>" class="action-btn action-delete" onclick="return confirm('Voulez-vous vraiment supprimer cet auteur ?');">🗑️ Supprimer</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once '../includes/footer.php'; ?>
