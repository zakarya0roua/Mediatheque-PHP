<?php
session_start();

if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once 'config/database.php';

$erreur = "";
$success = "";

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header('Location: ouvrages.php');
    exit;
}

// Récupérer l'ouvrage
$stmt = $pdo->prepare('SELECT * FROM ouvrages WHERE id = :id');
$stmt->execute([':id' => $id]);
$ouvrage = $stmt->fetch();

if (!$ouvrage) {
    header('Location: ouvrages.php');
    exit;
}

// Récupérer les catégories
$stmt = $pdo->prepare('SELECT * FROM categories');
$stmt->execute();
$categories = $stmt->fetchAll();

// Récupérer les catégories de l'ouvrage
$stmt = $pdo->prepare(
    'SELECT categorie_id FROM ouvrage_categories WHERE ouvrage_id = :id'
);
$stmt->execute([':id' => $id]);
$categoriesOuvrage = $stmt->fetchAll(PDO::FETCH_COLUMN);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $titre = trim($_POST['titre'] ?? '');
    $auteur = trim($_POST['auteur'] ?? '');
    $isbn = trim($_POST['isbn'] ?? '');
    $annee = trim($_POST['annee_publication'] ?? '');
    $nombre = trim($_POST['nombre_exemplaires'] ?? '');
    $catego = $_POST['categories'] ?? [];

    // Validation
    if ($titre === '' || $auteur === '' || $isbn === '') {
        $erreur = "Veuillez remplir les champs obligatoires.";
    } elseif (!is_array($catego) || empty($catego)) {
        $erreur = "Veuillez choisir au moins une catégorie.";
    } elseif ($annee !== '' && (!filter_var($annee, FILTER_VALIDATE_INT) || $annee < 500 || $annee > 2026)) {
        $erreur = "Année de publication invalide.";
    } elseif (!filter_var($nombre, FILTER_VALIDATE_INT) || $nombre < 1) {
        $erreur = "Nombre d'exemplaires invalide.";
    }

    if ($erreur === "") {
        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare(
                'UPDATE ouvrages
                 SET titre = :titre,
                     auteur = :auteur,
                     isbn = :isbn,
                     annee_publication = :annee,
                     nombre_exemplaires = :nombre
                 WHERE id = :id'
            );

            $stmt->execute([
                ':titre' => $titre,
                ':auteur' => $auteur,
                ':isbn' => $isbn,
                ':annee' => $annee === '' ? null : $annee,
                ':nombre' => $nombre,
                ':id' => $id
            ]);

            // Supprimer les anciennes catégories
            $stmt = $pdo->prepare(
                'DELETE FROM ouvrage_categories WHERE ouvrage_id = :id'
            );
            $stmt->execute([':id' => $id]);

            // Ajouter les nouvelles catégories
            $stmtCategorie = $pdo->prepare(
                'INSERT INTO ouvrage_categories (ouvrage_id, categorie_id)
                 VALUES (:ouvrage_id, :categorie_id)'
            );

            foreach ($catego as $categorieId) {
                $stmtCategorie->execute([
                    ':ouvrage_id' => $id,
                    ':categorie_id' => $categorieId
                ]);
            }

            $pdo->commit();
            $success = "Ouvrage modifié avec succès.";

            // Actualiser les catégories sélectionnées
            $categoriesOuvrage = $catego;

        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $erreur = "Erreur lors de la modification de l'ouvrage.";
        }
    }
}
?>