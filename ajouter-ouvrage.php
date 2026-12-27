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
    $annee = trim($_POST['annee_publication'] ?? '');
    $nombre = trim($_POST['nombre_exemplaires'] ?? '');
    $catego = $_POST['categories'] ?? [];

    // Validation des champs
    if ($titre === '' || $auteur === '' || $isbn === '') {
        $erreur = "Veuillez remplir les champs obligatoires.";

    } elseif (!is_array($catego) || empty($catego)) {
        $erreur = "Veuillez choisir au moins une catégorie.";

    } elseif ($annee !== '' && filter_var($annee, FILTER_VALIDATE_INT) === false) {
        $erreur = "Année de publication invalide.";

    } elseif ($annee !== '' && ($annee < 500 || $annee > 2026)) {
        $erreur = "Année de publication invalide.";

    } elseif (filter_var($nombre, FILTER_VALIDATE_INT) === false || $nombre < 1) {
        $erreur = "Nombre d'exemplaires invalide.";
    }

    if ($erreur === "") {
        try {
            $pdo->beginTransaction();

            // Ajouter l'ouvrage
            $stmt = $pdo->prepare(
                'INSERT INTO ouvrages
                (titre, auteur, isbn, annee_publication, nombre_exemplaires)
                VALUES (:titre, :auteur, :isbn, :annee, :nombre)'
            );

            $stmt->execute([
                ':titre' => $titre,
                ':auteur' => $auteur,
                ':isbn' => $isbn,
                ':annee' => $annee === '' ? null : $annee,
                ':nombre' => $nombre
            ]);

            $ouvrageId = $pdo->lastInsertId();

            // Ajouter les catégories
            $stmtCategorie = $pdo->prepare(
                'INSERT INTO ouvrage_categories (ouvrage_id, categorie_id)
                 VALUES (:ouvrage_id, :categorie_id)'
            );

            foreach ($catego as $categorieId) {
                $stmtCategorie->execute([
                    ':ouvrage_id' => $ouvrageId,
                    ':categorie_id' => $categorieId
                ]);
            }

            $pdo->commit();

            $success = "Ouvrage ajouté avec succès.";

        } catch (PDOException $e) {
            $pdo->rollBack();
            $erreur = "Erreur lors de l'ajout de l'ouvrage.";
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
    <title>Ajouter un ouvrage - Médiathèque</title>
</head>

<body class="min-h-screen bg-slate-50">

    <main class="max-w-3xl mx-auto px-4 py-10">

        <header class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-slate-800">
                    Ajouter un ouvrage
                </h1>
                <p class="text-slate-500 mt-2 text-sm">
                    Remplissez les informations du nouvel ouvrage.
                </p>
            </div>

            <a href="index.php" class="text-sm font-medium text-slate-600 hover:text-blue-600">
                ← Retour
            </a>
        </header>

        <section class="bg-white border border-slate-200 rounded-2xl shadow-sm p-5 sm:p-8">

            <h2 class="text-lg font-bold text-slate-800 mb-2">
                Informations de l'ouvrage
            </h2>

            <p class="text-sm text-slate-500 mb-6">
                Les champs marqués (*) sont obligatoires.
            </p>

            <?php if ($erreur !== ""): ?>
                <p class="mb-5 p-4 bg-red-100 text-red-700 rounded-xl">
                    <?= htmlspecialchars($erreur) ?>
                </p>
            <?php endif; ?>

            <?php if ($success !== ""): ?>
                <p class="mb-5 p-4 bg-green-100 text-green-700 rounded-xl">
                    <?= htmlspecialchars($success) ?>
                </p>
            <?php endif; ?>

            <form action="" method="POST" class="space-y-5">

                <div>
                    <label for="titre" class="block text-sm font-medium text-slate-700 mb-2">
                        Titre *
                    </label>
                    <input type="text" id="titre" name="titre" required
                        class="w-full px-4 py-3 border border-slate-300 rounded-xl">
                </div>

                <div>
                    <label for="auteur" class="block text-sm font-medium text-slate-700 mb-2">
                        Auteur *
                    </label>
                    <input type="text" id="auteur" name="auteur" required
                        class="w-full px-4 py-3 border border-slate-300 rounded-xl">
                </div>

                <div>
                    <label for="isbn" class="block text-sm font-medium text-slate-700 mb-2">
                        ISBN *
                    </label>
                    <input type="text" id="isbn" name="isbn" required
                        class="w-full px-4 py-3 border border-slate-300 rounded-xl">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                    <div>
                        <label for="annee_publication" class="block text-sm font-medium text-slate-700 mb-2">
                            Année de publication
                        </label>
                        <input type="number" id="annee_publication" name="annee_publication"
                            class="w-full px-4 py-3 border border-slate-300 rounded-xl">
                    </div>

                    <div>
                        <label for="nombre_exemplaires" class="block text-sm font-medium text-slate-700 mb-2">
                            Nombre d'exemplaires *
                        </label>
                        <input type="number" id="nombre_exemplaires" name="nombre_exemplaires"
                            min="1" required
                            class="w-full px-4 py-3 border border-slate-300 rounded-xl">
                    </div>

                </div>

                <div>
                    <label for="categories" class="block text-sm font-medium text-slate-700 mb-2">
                        Catégories *
                    </label>

                    <select id="categories" name="categories[]" multiple required
                        class="w-full px-4 py-3 border border-slate-300 rounded-xl min-h-36">

                        <?php foreach ($categories as $categorie): ?>
                            <option value="<?= htmlspecialchars($categorie['id']) ?>">
                                <?= htmlspecialchars($categorie['libelle']) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>

                    <p class="text-xs text-slate-400 mt-2">
                        Maintenez Ctrl pour sélectionner plusieurs catégories.
                    </p>
                </div>

                <div class="flex flex-col-reverse sm:flex-row justify-end gap-3 pt-5 border-t">

                    <a href="index.php"
                        class="text-center px-5 py-3 rounded-xl border border-slate-300 text-slate-600">
                        Annuler
                    </a>

                    <button type="submit"
                        class="px-6 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold">
                        + Ajouter l'ouvrage
                    </button>

                </div>

            </form>

        </section>

        <footer class="text-center text-xs text-slate-400 mt-8">
            Médiathèque — Gestion du catalogue
        </footer>

    </main>

</body>
</html>
