<?php
session_start();

if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once 'config/database.php';

$erreur = "";
$success = "";

$stmt = $pdo->prepare('SELECT * FROM categories');
$stmt->execute();
$categories = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $titre = trim($_POST['titre'] ?? '');
    $auteur = trim($_POST['auteur'] ?? '');
    $isbn = trim($_POST['isbn'] ?? '');
    $anneePub = trim($_POST['annee_publication'] ?? '');
    
    $nombre = filter_var(
        $_POST['nombre_exemplaires'],
        FILTER_VALIDATE_INT
    );
    $catego = $_POST['categories'] ?? [];



    if ($titre === '' || $auteur === '' || $isbn === '') {
        $erreur = "Veuillez remplir tous les champs obligatoires.";
    } elseif ($nombre === false || $nombre < 1) {
        $erreur = "Le nombre d'exemplaires doit être supérieur à 0.";
    }

    $annee = null;

    if ($erreur === "" && $anneePub !== "") {
        $annee = filter_var($anneePub, FILTER_VALIDATE_INT);
        if ($annee === false) {
            $erreur = "L'année doit être un nombre entier.";
        } elseif ($annee < 500 || $annee > 2026) {
            $erreur = "L'année doit être comprise entre 500 et 2026.";
        }
    }

    if (empty($catego) && $erreur === "") {
        $erreur = "Veuillez sélectionner au moins une catégorie";
    } elseif ($erreur === "") {
        $categoriesValides = [];
        foreach ($catego as $categorieId) {

            $categorieId = filter_var($categorieId, FILTER_VALIDATE_INT);


            if ($categorieId === false) {
                $erreur = "L'identifiant de la catégorie est invalide.";
                break;
            } elseif (!in_array($categorieId, array_column($categories, 'id'))) {
                $erreur = "Une catégorie sélectionnée est invalide.";
                break;
            }
            $categoriesValides[] = $categorieId;
        }
    }

    if ($erreur === "") {
        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare('INSERT INTO ouvrages (titre, auteur, isbn, annee_publication, nombre_exemplaires)
                VALUES (:titre, :auteur, :isbn, :annee, :nombre);
            ');
            $stmt->execute([
                ':titre' => $titre,
                ':auteur' => $auteur,
                ':isbn' => $isbn,
                ':annee' => $annee,
                ':nombre' => $nombre
            ]);
            $ouvrageId = $pdo->lastInsertId();

            foreach ($categoriesValides as $categorie) {
                $dd = $pdo->prepare('INSERT INTO ouvrage_categories(ouvrage_id, categorie_id) 
                        VALUES (:ouvrage_id, :categorie_id);
                ');
                $dd->execute([
                    ':ouvrage_id' => $ouvrageId,
                    ':categorie_id' => $categorie
                ]);
            }
            $pdo->commit();
            $success = "L'ouvrage a été ajouté avec succès.";
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $erreur = "Une erreur est survenue lors de l'ajout de l'ouvrage.";
        }
    }
}




?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Ajouter un ouvrage</title>
</head>

<body class="min-h-screen bg-gray-100 p-6">
    <div class="max-w-2xl mx-auto bg-white p-8 rounded-xl shadow-md">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">
            Ajouter un ouvrage
        </h1>
        <form action="" method="POST" class="space-y-5">
            <div>
                <label class="block mb-2 font-medium">Titre</label>
                <input type="text" name="titre" required
                    class="w-full border rounded-lg p-3 focus:ring-2 focus:ring-blue-500 outline-none">
            </div>
            <div>
                <label class="block mb-2 font-medium">Auteur</label>
                <input type="text" name="auteur" required
                    class="w-full border rounded-lg p-3 focus:ring-2 focus:ring-blue-500 outline-none">
            </div>
            <div>
                <label class="block mb-2 font-medium">ISBN</label>
                <input type="text" name="isbn" required
                    class="w-full border rounded-lg p-3 focus:ring-2 focus:ring-blue-500 outline-none">
            </div>

            <div>
                <label class="block mb-2 font-medium">Année de publication</label>
                <input type="number" name="annee_publication" min="500" max="2026"
                    class="w-full border rounded-lg p-3 focus:ring-2 focus:ring-blue-500 outline-none">
            </div>

            <div>
                <label class="block mb-2 font-medium">Nombre d'exemplaires</label>
                <input type="number" name="nombre_exemplaires" min="1" value="1" required
                    class="w-full border rounded-lg p-3 focus:ring-2 focus:ring-blue-500 outline-none">
            </div>

            <div>
                <label class="block mb-2 font-medium">Catégories</label>
                <select name="categories[]" multiple required
                    class="w-full border rounded-lg p-3 focus:ring-2 focus:ring-blue-500 outline-none">
                    <?php foreach ($categories as $cataloge) : ?>
                        <option value="<?= htmlspecialchars($cataloge['id']) ?>">
                            <?= htmlspecialchars($cataloge['libelle']) ?>
                        </option>
                    <?php endforeach ?>
                </select>
                <p class="text-sm text-gray-500 mt-2">
                    Maintenez Ctrl pour sélectionner plusieurs catégories.
                </p>
            </div>

            <button type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition">
                Ajouter l'ouvrage
            </button>
            <?php if ($erreur !== ""): ?>
                <p class="mt-4 p-3 rounded-lg text-sm font-medium text-center bg-red-100 text-red-700 border border-red-200">
                    <?= htmlspecialchars($erreur) ?>
                </p>
            <?php elseif ($success !== ""): ?>
                <p class="mt-4 p-3 rounded-lg text-sm font-medium text-center bg-green-100 text-green-700 border border-green-200">
                    <?= htmlspecialchars($success) ?>
                </p>
            <?php endif; ?>
        </form>

    </div>

</body>

</html>