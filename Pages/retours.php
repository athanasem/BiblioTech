<?php
require_once '../includes/auth.php';
requireLogin();
require_once '../includes/header.php';
require_once '../includes/functions.php';

$retours = getHistoriqueRetours();
?>

<div class="page-header animate-on-scroll">
    <span class="page-icon">📥</span>
    <h2>Historique des Retours</h2>
</div>

<?php if ($flash = getFlash()): ?>
    <div class="alert <?= $flash['type']; ?>"><?= e($flash['msg']); ?></div>
<?php endif; ?>

<div class="alert success animate-on-scroll">
    ℹ️ Pour enregistrer le retour d'un livre, veuillez vous rendre dans la section <strong><a href="emprunts.php" style="color: inherit; text-decoration: underline;">Emprunts</a></strong>.
</div>

<div class="table-responsive animate-on-scroll">
    <table>
        <thead>
            <tr>
                <th>Date du retour (effectif)</th>
                <th>Livre</th>
                <th>Membre</th>
                <th>Date d'emprunt</th>
                <th>Date prévue</th>
                <th>Statut final</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($retours)): ?>
                <tr><td colspan="6" style="text-align:center;">Aucun retour enregistré</td></tr>
            <?php else: ?>
                <?php foreach ($retours as $r): ?>
                    <?php 
                        // Vérifier s'il a été rendu en retard
                        $datePrevue = strtotime($r['date_retour']);
                        $dateEffective = strtotime(date('Y-m-d', strtotime($r['date_retour_effective'])));
                        $estEnRetard = $dateEffective > $datePrevue;
                    ?>
                    <tr>
                        <td>
                            <strong><?= date('d/m/Y à H:i', strtotime($r['date_retour_effective'])); ?></strong>
                        </td>
                        <td><strong><?= e($r['titre']); ?></strong></td>
                        <td><?= e($r['nom']); ?> <?= e($r['prenom']); ?></td>
                        <td><?= date('d/m/Y', strtotime($r['date_emprunt'])); ?></td>
                        <td><?= date('d/m/Y', strtotime($r['date_retour'])); ?></td>
                        <td>
                            <?php if ($estEnRetard): ?>
                                <span class="status-badge status-retard">Rendu en retard</span>
                            <?php else: ?>
                                <span class="status-badge status-actif">Rendu à temps</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once '../includes/footer.php'; ?>
