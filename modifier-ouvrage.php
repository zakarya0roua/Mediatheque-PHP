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

$stmt = $pdo->prepare('SELECT * FROM ouvrages WHERE id = :id');
$stmt->execute([':id' => $id]);
$ouvrage = $stmt->fetch();

if (!$ouvrage) {
    header('Location: ouvrages.php');
    exit;
}

$stmt = $pdo->query('SELECT * FROM categories');
$categories = $stmt->fetchAll();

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

    if ($titre === '' || $auteur === '' || $isbn === '') {
        $erreur = "Veuillez remplir les champs obligatoires.";
    } elseif (!is_array($catego) || empty($catego)) {
        $erreur = "Veuillez choisir au moins une catégorie.";
    } elseif (
        $annee !== '' &&
        (filter_var($annee, FILTER_VALIDATE_INT) === false || $annee < 500 || $annee > 2026)
    ) {
        $erreur = "Année de publication invalide.";
    } elseif (
        filter_var($nombre, FILTER_VALIDATE_INT) === false || $nombre < 1
    ) {
        $erreur = "Nombre d'exemplaires invalide.";
    }

    if ($erreur === '') {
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

            $stmt = $pdo->prepare(
                'DELETE FROM ouvrage_categories WHERE ouvrage_id = :id'
            );
            $stmt->execute([':id' => $id]);

            $stmt = $pdo->prepare(
                'INSERT INTO ouvrage_categories (ouvrage_id, categorie_id)
                 VALUES (:ouvrage_id, :categorie_id)'
            );

            foreach ($catego as $categorieId) {
                $stmt->execute([
                    ':ouvrage_id' => $id,
                    ':categorie_id' => $categorieId
                ]);
            }

            $pdo->commit();

            $success = "Ouvrage modifié avec succès.";
            $categoriesOuvrage = $catego;

            header("Location: index.php");
            exit;
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $erreur = "Erreur lors de la modification.";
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
    <title>Modifier un ouvrage</title>
</head>

<body class="min-h-screen bg-gray-100">

    <div class="max-w-3xl mx-auto px-4 py-10">

        <div class="bg-white rounded-2xl shadow-md p-8">

            <div class="mb-8">
                <h1 class="text-2xl font-bold text-gray-800">
                    Modifier un ouvrage
                </h1>
                <p class="text-gray-500 mt-2">
                    Modifiez les informations de votre ouvrage.
                </p>
            </div>

            <?php if ($erreur !== ""): ?>
                <div class="bg-red-100 text-red-700 p-3 rounded-lg mb-5">
                    <?= htmlspecialchars($erreur) ?>
                </div>
            <?php endif; ?>

            <?php if ($success !== ""): ?>
                <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-5">
                    <?= htmlspecialchars($success) ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="space-y-5">

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Titre *
                    </label>
                    <input
                        type="text"
                        name="titre"
                        value="<?= htmlspecialchars($ouvrage['titre']) ?>"
                        required
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Auteur *
                    </label>
                    <input
                        type="text"
                        name="auteur"
                        value="<?= htmlspecialchars($ouvrage['auteur']) ?>"
                        required
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        ISBN *
                    </label>
                    <input
                        type="text"
                        name="isbn"
                        value="<?= htmlspecialchars($ouvrage['isbn']) ?>"
                        required
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Année de publication
                    </label>
                    <input
                        type="number"
                        name="annee_publication"
                        value="<?= htmlspecialchars($ouvrage['annee_publication'] ?? '') ?>"
                        min="500"
                        max="2026"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Nombre d'exemplaires *
                    </label>
                    <input
                        type="number"
                        name="nombre_exemplaires"
                        value="<?= htmlspecialchars($ouvrage['nombre_exemplaires']) ?>"
                        min="1"
                        required
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Catégories *
                    </label>

                    <select
                        name="categories[]"
                        multiple
                        required
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <?php foreach ($categories as $categorie): ?>
                            <option
                                value="<?= htmlspecialchars($categorie['id']) ?>"
                                <?= in_array($categorie['id'], $categoriesOuvrage) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($categorie['libelle']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <p class="text-xs text-gray-500 mt-2">
                        Maintenez Ctrl pour sélectionner plusieurs catégories.
                    </p>
                </div>

                <div class="flex flex-col sm:flex-row gap-3 pt-4">

                    <button
                        type="submit"
                        class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 rounded-lg transition">
                        Enregistrer les modifications
                    </button>

                    <a
                        href="ouvrages.php"
                        class="flex-1 text-center bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold py-3 rounded-lg transition">
                        Annuler
                    </a>

                </div>

            </form>

        </div>

    </div>

</body>

</html>