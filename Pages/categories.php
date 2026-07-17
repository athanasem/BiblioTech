<?php
require_once '../includes/auth.php';
requireLogin();
require_once '../includes/header.php';
require_once '../includes/functions.php';

$categorieModif = null;

// --- SUPPRESSION ---
if (isset($_GET['action']) && $_GET['action'] === 'supprimer' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    if (supprimerCategorie($id)) {
        setFlash("Catégorie supprimée avec succès !");
    } else {
        setFlash("Impossible de supprimer (catégorie liée à des livres)", "error");
    }
    header("Location: categories.php");
    exit;
}

// --- PREPARATION MODIFICATION ---
if (isset($_GET['action']) && $_GET['action'] === 'modifier' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $categorieModif = getCategorieById($id);
}

// --- TRAITEMENT DU FORMULAIRE ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = sanitize($_POST['nom']);

    if (isset($_POST['id_modif']) && !empty($_POST['id_modif'])) {
        $id = (int)$_POST['id_modif'];
        if (modifierCategorie($id, $nom)) {
            setFlash("Catégorie modifiée avec succès !");
            header("Location: categories.php");
            exit;
        } else {
            setFlash("Erreur lors de la modification", "error");
        }
    } else {
        if (ajouterCategorie($nom)) {
            setFlash("Catégorie ajoutée avec succès !");
            header("Location: categories.php");
            exit;
        } else {
            setFlash("Erreur lors de l'ajout de la catégorie", "error");
        }
    }
}

$categories = getCategories();
?>

<div class="page-header animate-on-scroll">
    <span class="page-icon">📂</span>
    <h2>Gestion des Catégories</h2>
</div>

<?php if ($flash = getFlash()): ?>
    <div class="alert <?= $flash['type']; ?>"><?= e($flash['msg']); ?></div>
<?php endif; ?>

<form method="post" class="form-ajout animate-on-scroll">
    <input type="hidden" name="id_modif" value="<?= $categorieModif ? e($categorieModif['id']) : '' ?>">
    
    <div class="form-group">
        <label for="nom">Nom de la catégorie :</label>
        <input type="text" name="nom" id="nom" value="<?= $categorieModif ? e($categorieModif['nom']) : '' ?>" placeholder="Ex: Fiction, Science..." required>
    </div>
    
    <button type="submit" class="btn"><?= $categorieModif ? '✏️ Modifier' : '➕ Ajouter' ?></button>
    
    <?php if ($categorieModif): ?>
        <a href="categories.php" class="btn btn-danger">❌ Annuler</a>
    <?php endif; ?>
</form>

<h3 class="animate-on-scroll">📋 Liste des catégories</h3>
<div class="table-responsive animate-on-scroll">
    <table>
        <thead>
            <tr>
                <th>ID</th><th>Nom</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($categories)): ?>
                <tr><td colspan="3" style="text-align:center;">Aucune catégorie enregistrée</td></tr>
            <?php else: ?>
                <?php foreach ($categories as $c): ?>
                    <tr>
                        <td><?= e($c['id']); ?></td>
                        <td><strong><?= e($c['nom']); ?></strong></td>
                        <td>
                            <a href="categories.php?action=modifier&id=<?= e($c['id']); ?>" class="action-btn action-edit">✏️ Modifier</a>
                            <a href="categories.php?action=supprimer&id=<?= e($c['id']); ?>" class="action-btn action-delete" onclick="return confirm('Voulez-vous supprimer cette catégorie ?');">🗑️ Supprimer</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once '../includes/footer.php'; ?>
