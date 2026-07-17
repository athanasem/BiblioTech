<?php
// =============================================
// functions.php — Fonctions utilitaires + BDD
// =============================================

require_once __DIR__ . '/config.php';

// Sécuriser l'affichage
function e(string $v): string {
    return htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
}

// Nettoyer une entrée
function sanitize(string $v): string {
    return trim(strip_tags($v));
}

// Générer un matricule
function generateMatricule(): string {
    $pdo = getPDO();
    do {
        $m = 'MBR-' . date('Y') . '-' . str_pad(rand(1,999), 3, '0', STR_PAD_LEFT);
        $s = $pdo->prepare("SELECT id FROM membres WHERE matricule = ?");
        $s->execute([$m]);
    } while ($s->fetch());
    return $m;
}

// Messages flash
function setFlash(string $msg, string $type = 'success'): void {
    if (session_status() === PHP_SESSION_NONE) session_start();
    $_SESSION['flash'] = ['msg' => $msg, 'type' => $type];
}

function getFlash(): ?array {
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (isset($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $f;
    }
    return null;
}

// ===== AUTEURS =====
function getAuteurs(): array {
    return getPDO()->query("SELECT * FROM auteurs ORDER BY nom")->fetchAll();
}

function ajouterAuteur(string $nom, string $prenom): bool {
    $stmt = getPDO()->prepare("INSERT INTO auteurs (nom, prenom) VALUES (?, ?)");
    return $stmt->execute([$nom, $prenom]);
}

function getAuteurById($id) {
    $pdo = getPDO();
    $stmt = $pdo->prepare("SELECT * FROM auteurs WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function modifierAuteur($id, $nom, $prenom) {
    $pdo = getPDO();
    $stmt = $pdo->prepare("UPDATE auteurs SET nom = ?, prenom = ? WHERE id = ?");
    return $stmt->execute([$nom, $prenom, $id]);
}

function supprimerAuteur($id) {
    $pdo = getPDO();
    try {
        $stmt = $pdo->prepare("DELETE FROM auteurs WHERE id = ?");
        return $stmt->execute([$id]);
    } catch (PDOException $e) {
        return false; // Erreur si l'auteur est lié à des livres
    }
}

// ===== CATÉGORIES =====
function getCategories(): array {
    return getPDO()->query("SELECT * FROM categories ORDER BY nom")->fetchAll();
}

function ajouterCategorie(string $nom): bool {
    $stmt = getPDO()->prepare("INSERT INTO categories (nom) VALUES (?)");
    return $stmt->execute([$nom]);
}

function getCategorieById($id) {
    $pdo = getPDO();
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function modifierCategorie($id, $nom) {
    $pdo = getPDO();
    $stmt = $pdo->prepare("UPDATE categories SET nom = ? WHERE id = ?");
    return $stmt->execute([$nom, $id]);
}

function supprimerCategorie($id) {
    $pdo = getPDO();
    try {
        $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
        return $stmt->execute([$id]);
    } catch (PDOException $e) {
        return false;
    }
}

// ===== LIVRES =====
function getLivres(): array {
    $sql = "SELECT l.*, a.nom AS auteur_nom, a.prenom AS auteur_prenom, c.nom AS categorie_nom 
            FROM livres l 
            JOIN auteurs a ON l.auteur_id = a.id 
            JOIN categories c ON l.cat_id = c.id 
            ORDER BY l.titre";
    return getPDO()->query($sql)->fetchAll();
}

function ajouterLivre(string $titre, int $auteur_id, int $cat_id): bool {
    $stmt = getPDO()->prepare("INSERT INTO livres (titre, auteur_id, cat_id) VALUES (?, ?, ?)");
    return $stmt->execute([$titre, $auteur_id, $cat_id]);
}

function getLivreById($id) {
    $pdo = getPDO();
    $stmt = $pdo->prepare("SELECT * FROM livres WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function modifierLivre($id, $titre, $auteur_id, $cat_id) {
    $pdo = getPDO();
    $stmt = $pdo->prepare("UPDATE livres SET titre = ?, auteur_id = ?, cat_id = ? WHERE id = ?");
    return $stmt->execute([$titre, $auteur_id, $cat_id, $id]);
}

function supprimerLivre($id) {
    $pdo = getPDO();
    $stmt = $pdo->prepare("DELETE FROM livres WHERE id = ?");
    return $stmt->execute([$id]);
}

// ===== MEMBRES =====
function getMembres(): array {
    return getPDO()->query("SELECT * FROM membres ORDER BY nom")->fetchAll();
}

function ajouterMembre(string $nom, string $prenom, string $email): bool {
    $matricule = generateMatricule();
    $stmt = getPDO()->prepare("INSERT INTO membres (matricule, nom, prenom, email, statut) VALUES (?, ?, ?, ?, 'Actif')");
    return $stmt->execute([$matricule, $nom, $prenom, $email]);
}

function getMembreById($id) {
    $pdo = getPDO();
    $stmt = $pdo->prepare("SELECT * FROM membres WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function modifierMembre($id, $nom, $prenom, $email) {
    $pdo = getPDO();
    $stmt = $pdo->prepare("UPDATE membres SET nom = ?, prenom = ?, email = ? WHERE id = ?");
    return $stmt->execute([$nom, $prenom, $email, $id]);
}

function supprimerMembre($id) {
    $pdo = getPDO();
    try {
        $stmt = $pdo->prepare("DELETE FROM membres WHERE id = ?");
        return $stmt->execute([$id]);
    } catch (PDOException $e) {
        return false;
    }
}

function changerStatutMembre(int $id, string $statut): bool {
    $stmt = getPDO()->prepare("UPDATE membres SET statut = ? WHERE id = ?");
    return $stmt->execute([$statut, $id]);
}

// ===== EMPRUNTS =====
function updateOverdueEmprunts(): void {
    getPDO()->query("UPDATE emprunts SET statut = 'en_retard' WHERE statut = 'en_cours' AND date_retour < CURDATE()");
}

function getEmprunts(string $statut = 'en_cours'): array {
    updateOverdueEmprunts();
    $sql = "SELECT e.*, l.titre, m.nom, m.prenom 
            FROM emprunts e 
            JOIN livres l ON e.livre_id = l.id 
            JOIN membres m ON e.membre_id = m.id 
            WHERE e.statut = ? ORDER BY e.date_retour";
    $stmt = getPDO()->prepare($sql);
    $stmt->execute([$statut]);
    return $stmt->fetchAll();
}

function getAllEmprunts(): array {
    updateOverdueEmprunts();
    $sql = "SELECT e.*, l.titre, m.nom, m.prenom 
            FROM emprunts e 
            JOIN livres l ON e.livre_id = l.id 
            JOIN membres m ON e.membre_id = m.id 
            ORDER BY e.date_emprunt DESC";
    return getPDO()->query($sql)->fetchAll();
}

function emprunterLivre(int $idLivre, int $idMembre, string $dateRetour): bool {
    $pdo = getPDO();
    $stmtMembre = $pdo->prepare("SELECT statut FROM membres WHERE id = ?");
    $stmtMembre->execute([$idMembre]);
    $membre = $stmtMembre->fetch();
    
    if (!$membre || $membre['statut'] !== 'Actif') {
        return false;
    }

    try {
        $pdo->beginTransaction();
        $stmt = $pdo->prepare("INSERT INTO emprunts (livre_id, membre_id, date_emprunt, date_retour, statut) VALUES (?, ?, NOW(), ?, 'en_cours')");
        $stmt->execute([$idLivre, $idMembre, $dateRetour]);
        $pdo->prepare("UPDATE livres SET statut = 'emprunté' WHERE id = ?")->execute([$idLivre]);
        $pdo->commit();
        return true;
    } catch (Exception $e) {
        $pdo->rollBack();
        return false;
    }
}

// ===== RETOURS =====
function retournerLivre(int $idEmprunt): bool {
    $pdo = getPDO();
    try {
        $stmt = $pdo->prepare("SELECT livre_id FROM emprunts WHERE id = ?");
        $stmt->execute([$idEmprunt]);
        $emprunt = $stmt->fetch();
        if (!$emprunt) return false;

        $pdo->beginTransaction();
        $pdo->prepare("UPDATE emprunts SET statut = 'rendu' WHERE id = ?")->execute([$idEmprunt]);
        $pdo->prepare("INSERT INTO retours (emprunt_id, date_retour_effective) VALUES (?, NOW())")->execute([$idEmprunt]);
        $pdo->prepare("UPDATE livres SET statut = 'disponible' WHERE id = ?")->execute([$emprunt['livre_id']]);
        $pdo->commit();
        return true;
    } catch (Exception $e) {
        $pdo->rollBack();
        return false;
    }
}

function getHistoriqueRetours(): array {
    $sql = "SELECT r.*, e.date_emprunt, e.date_retour, l.titre, m.nom, m.prenom 
            FROM retours r 
            JOIN emprunts e ON r.emprunt_id = e.id 
            JOIN livres l ON e.livre_id = l.id 
            JOIN membres m ON e.membre_id = m.id 
            ORDER BY r.date_retour_effective DESC";
    return getPDO()->query($sql)->fetchAll();
}

// ===== RAPPORTS =====
function sauvegarderRapport(string $titre, string $contenu): bool {
    $stmt = getPDO()->prepare("INSERT INTO rapports (titre, contenu) VALUES (?, ?)");
    return $stmt->execute([$titre, $contenu]);
}

function getRapports(): array {
    return getPDO()->query("SELECT * FROM rapports ORDER BY date_creation DESC")->fetchAll();
}
