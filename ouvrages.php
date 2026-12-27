<?php
session_start();

if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once 'config/database.php';
require_once 'functions/ouvrages.php';

$isSearch = isset($_GET['search']);
$search = trim($_GET['search'] ?? '');

$ouvrages = getAllOuvrages($pdo);

if ($isSearch && $search !== '') {
    $ouvrages = searchOuvrages($pdo, $search, $search);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catalogue des ouvrages</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50 min-h-screen">

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5 mb-10">

            <div>
                <span class="text-sm font-semibold text-purple-600 uppercase tracking-wider">
                    Médiathèque
                </span>

                <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mt-2">
                    Catalogue des ouvrages
                </h1>

                <p class="text-gray-500 mt-2">
                    Consultez et recherchez les ouvrages disponibles.
                </p>
            </div>

            <div class="bg-purple-100 text-purple-700 px-5 py-3 rounded-xl">
                <span class="text-sm font-medium">
                    Total des ouvrages :
                    <strong><?= count($ouvrages) ?></strong>
                </span>
            </div>

        </div>

        <!-- Search -->
        <div class="bg-white border border-gray-200 rounded-2xl p-5 shadow-sm mb-8">

            <form action="ouvrages.php" method="GET"
                class="flex flex-col sm:flex-row gap-3">

                <div class="flex-1 relative">
                    <input
                        type="text"
                        name="search"
                        value="<?= htmlspecialchars($search) ?>"
                        placeholder="Rechercher par titre ou auteur..."
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition">
                </div>

                <button
                    type="submit"
                    class="px-7 py-3 bg-purple-600 text-white font-semibold rounded-xl hover:bg-purple-700 transition">
                    Rechercher
                </button>

                <?php if ($search !== '') : ?>
                    <a href="ouvrages.php"
                        class="px-7 py-3 bg-gray-100 text-gray-700 text-center font-medium rounded-xl hover:bg-gray-200 transition">
                        Réinitialiser
                    </a>
                <?php endif; ?>

            </form>

        </div>

        <!-- Results -->
        <?php if ($ouvrages === []) : ?>

            <div class="bg-white border border-gray-200 rounded-2xl p-12 text-center shadow-sm">

                <div class="text-5xl mb-4">📚</div>

                <h2 class="text-xl font-bold text-gray-800 mb-2">
                    Aucun ouvrage trouvé
                </h2>

                <p class="text-gray-500">
                    Essayez avec un autre titre ou nom d'auteur.
                </p>

            </div>

        <?php else : ?>

            <div class="mb-5">
                <h2 class="text-lg font-semibold text-gray-800">
                    Liste des ouvrages
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    <?= count($ouvrages) ?> résultat(s) trouvé(s)
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

                <?php foreach ($ouvrages as $ouvrage) : ?>

                    <article class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm hover:shadow-lg hover:border-purple-200 transition duration-300">

                        <div class="flex items-start justify-between mb-5">

                            <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                                <span class="text-2xl">📚</span>
                            </div>

                            <span class="text-xs font-semibold bg-green-100 text-green-700 px-3 py-1.5 rounded-full">
                                Disponible
                            </span>

                        </div>

                        <h3 class="text-xl font-bold text-gray-900 mb-2">
                            <?= htmlspecialchars($ouvrage['titre']) ?>
                        </h3>

                        <p class="text-gray-500 text-sm mb-5">
                            Par <?= htmlspecialchars($ouvrage['auteur']) ?>
                        </p>

                        <div class="space-y-3 border-t border-gray-100 pt-4">

                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500">Année</span>
                                <span class="font-medium text-gray-800">
                                    <?= htmlspecialchars((string)($ouvrage['annee_publication'] ?? 'Non renseignée')) ?>
                                </span>
                            </div>

                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500">Exemplaires</span>
                                <span class="font-semibold text-purple-700">
                                    <?= (int)$ouvrage['nombre_exemplaires'] ?>
                                </span>
                            </div>

                            <div class="flex justify-between text-sm gap-3">
                                <span class="text-gray-500">ISBN</span>
                                <span class="text-gray-800 font-medium text-right break-all">
                                    <?= htmlspecialchars($ouvrage['isbn']) ?>
                                </span>
                            </div>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </main>

</body>
</html>
