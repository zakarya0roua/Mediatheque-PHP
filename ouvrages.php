<?php
session_start();
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once 'config/database.php';
require_once 'functions/ouvrages.php';

$isSearche = isset(($_GET['search']));
$ouvrages = getAllOuvrages($pdo);
if ($isSearche && (trim($_GET['search']) !== '') ) {
    $ouvrages = searchOuvrages($pdo, $_GET['search'], $_GET['search']);
}

?>


<div class="max-w-6xl mx-auto px-6 py-10">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">
                Catalogue des ouvrages
            </h1>
            <p class="text-gray-500 mt-2">
                Consultez et recherchez les ouvrages disponibles.
            </p>
        </div>
    </div>
    <form action="ouvrages.php" method="GET"
        class="flex flex-col sm:flex-row gap-3 mb-8">
        <input
            type="text"
            name="search"
            placeholder="Rechercher par titre ou auteur..."
            class="flex-1 px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500">
        <button
            type="submit"
            class="px-6 py-3 bg-purple-600 text-white font-medium rounded-xl hover:bg-purple-700 transition">
            Rechercher
        </button>
    </form>
    <!-- Books Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Book Card -->
        <?php foreach ($ouvrages as $ouvrage) : ?>
            <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm hover:shadow-md transition">
                <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center mb-4">
                    <span class="text-2xl">📚</span>
                </div>
                <h2 class="text-lg font-bold text-gray-900 mb-2">
                    <?= htmlspecialchars($ouvrage['titre']) ?>
                </h2>
                <p class="text-gray-500 text-sm mb-4">
                    <?= htmlspecialchars($ouvrage['auteur']) ?>
                </p>
                <p class="text-gray-500 text-sm mb-4">
                    <?= htmlspecialchars((string)($ouvrage['annee_publication'] ?? 'Non renseignee')) ?>
                </p>
                <div class="flex items-center justify-between">
                    <span class="text-xs bg-green-100 text-green-700 px-3 py-1 rounded-full">
                        <?= htmlspecialchars('Exemplaires :' . $ouvrage['nombre_exemplaires']) ?>
                    </span>
                    <span class="text-sm text-gray-400">
                        <?= htmlspecialchars($ouvrage['isbn']) ?>
                    </span>
                </div>
            </div>
        <?php endforeach ?>
    </div>
    <?php if ($ouvrages === []) : ?>
        <div class="text-center py-12">
            <p class="text-gray-500">
                Aucun ouvrage trouvé.
            </p>
        </div>
    <?php endif ?>

</div>