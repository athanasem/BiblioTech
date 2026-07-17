<?php
require_once '../includes/auth.php';
requireLogin();
require_once '../includes/header.php';
require_once '../includes/functions.php';

$livreModif = null;

// --- SUPPRESSION ---
if (isset($_GET['action']) && $_GET['action'] === 'supprimer' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    if (supprimerLivre($id)) {
        setFlash("Livre supprimé avec succès !");
    } else {
        setFlash("Erreur lors de la suppression", "error");
    }
    header("Location: livres.php");
    exit;
}

// --- PREPARATION MODIFICATION ---
if (isset($_GET['action']) && $_GET['action'] === 'modifier' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $livreModif = getLivreById($id);
}

// --- TRAITEMENT DU FORMULAIRE ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = sanitize($_POST['titre']);
    $auteur_id = (int) $_POST['auteur_id'];
    $cat_id = (int) $_POST['cat_id'];

    if (isset($_POST['id_modif']) && !empty($_POST['id_modif'])) {
        $id = (int)$_POST['id_modif'];
        if (modifierLivre($id, $titre, $auteur_id, $cat_id)) {
            setFlash("Livre modifié avec succès !");
            header("Location: livres.php");
            exit;
        } else {
            setFlash("Erreur lors de la modification", "error");
        }
    } else {
        if (ajouterLivre($titre, $auteur_id, $cat_id)) {
            setFlash("Livre ajouté avec succès !");
            header("Location: livres.php");
            exit;
        } else {
            setFlash("Erreur lors de l'ajout du livre", "error");
        }
    }
}

$auteurs = getAuteurs();
$categories = getCategories();
$livres = getLivres();
?>

<div class="page-header animate-on-scroll">
    <span class="page-icon">📖</span>
    <h2>Gestion des Livres</h2>
</div>

<?php if ($flash = getFlash()): ?>
    <div class="alert <?= $flash['type']; ?>"><?= e($flash['msg']); ?></div>
<?php endif; ?>

<form method="post" class="form-ajout animate-on-scroll">
    <input type="hidden" name="id_modif" value="<?= $livreModif ? e($livreModif['id']) : '' ?>">
    
    <div class="form-group">
        <label for="titre">Titre :</label>
        <input type="text" name="titre" id="titre" value="<?= $livreModif ? e($livreModif['titre']) : '' ?>" placeholder="Titre du livre" required>
    </div>
    
    <div class="form-group">
        <label for="auteur_id">Auteur :</label>
        <select name="auteur_id" id="auteur_id" required>
            <option value="">-- Choisir un auteur --</option>
            <?php foreach ($auteurs as $a): ?>
                <option value="<?= e($a['id']); ?>" <?= ($livreModif && $livreModif['auteur_id'] == $a['id']) ? 'selected' : '' ?>>
                    <?= e($a['nom']); ?> <?= e($a['prenom']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    
    <div class="form-group">
        <label for="cat_id">Catégorie :</label>
        <select name="cat_id" id="cat_id" required>
            <option value="">-- Choisir une catégorie --</option>
            <?php foreach ($categories as $c): ?>
                <option value="<?= e($c['id']); ?>" <?= ($livreModif && $livreModif['cat_id'] == $c['id']) ? 'selected' : '' ?>>
                    <?= e($c['nom']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    
    <button type="submit" class="btn"><?= $livreModif ? '✏️ Modifier' : '➕ Ajouter' ?></button>
    
    <?php if ($livreModif): ?>
        <a href="livres.php" class="btn btn-danger">❌ Annuler</a>
    <?php endif; ?>
</form>

<h3 class="animate-on-scroll">📋 Liste des livres</h3>
<div class="table-responsive animate-on-scroll">
    <table>
        <thead>
            <tr>
                <th>ID</th><th>Titre</th><th>Auteur</th><th>Catégorie</th><th>Statut</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($livres)): ?>
                <tr><td colspan="6" style="text-align:center;">Aucun livre enregistré</td></tr>
            <?php else: ?>
                <?php foreach ($livres as $l): ?>
                    <tr>
                        <td><?= e($l['id']); ?></td>
                        <td><strong><?= e($l['titre']); ?></strong></td>
                        <td><?= e($l['auteur_nom']); ?> <?= e($l['auteur_prenom']); ?></td>
                        <td><?= e($l['categorie_nom']); ?></td>
                        <td>
                            <span class="status-badge status-<?= $l['statut'] === 'disponible' ? 'disponible' : 'emprunte' ?>">
                                <?= ucfirst(e($l['statut'])); ?>
                            </span>
                        </td>
                        <td>
                            <a href="livres.php?action=modifier&id=<?= e($l['id']); ?>" class="action-btn action-edit">✏️ Modifier</a>
                            <a href="livres.php?action=supprimer&id=<?= e($l['id']); ?>" class="action-btn action-delete" onclick="return confirm('Supprimer ce livre ?');">🗑️ Supprimer</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once '../includes/footer.php'; ?>
