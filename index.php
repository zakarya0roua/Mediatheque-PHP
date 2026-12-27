<?php
session_start();

if (empty($_SESSION["user_id"])) {
    header('Location: login.php');
    exit;
}

require_once 'config/database.php';
require_once 'functions/ouvrages.php';

$ouvrages = getAllOuvrages($pdo);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Médiathèque - Catalogue</title>
</head>
<body class="min-h-screen bg-slate-50">
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-10">
        <header class="flex flex-col md:flex-row md:items-center md:justify-between gap-5 mb-8">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-slate-800">
                    Bienvenue à la médiathèque
                </h1>
                <p class="text-slate-500 mt-2 text-sm sm:text-base">
                    Consultez et gérez votre catalogue d'ouvrages.
                </p>
            </div>
            <a href="ajouter-ouvrage.php"
                class="w-full md:w-auto inline-flex justify-center items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-3 rounded-xl transition shadow-sm">
                <span class="text-xl">+</span>
                Ajouter un ouvrage
            </a>
        </header>
        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
            <div class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-sm">
                <p class="text-sm font-medium text-slate-500">
                    Total des ouvrages
                </p>
                <p class="text-3xl font-bold text-slate-800 mt-2">
                    <?= count($ouvrages) ?>
                </p>
                <p class="text-xs text-slate-400 mt-2">
                    Ouvrages dans le catalogue
                </p>
            </div>
        </section>
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-5 sm:p-6 border-b border-slate-200">
                <h2 class="text-lg sm:text-xl font-bold text-slate-800">
                    Catalogue des ouvrages
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    Gérez les ouvrages de votre médiathèque.
                </p>
            </div>
            <?php if (empty($ouvrages)): ?>
                <div class="text-center py-14 px-5">
                    <div class="text-4xl mb-4">📚</div>
                    <p class="text-slate-600 font-semibold">
                        Aucun ouvrage disponible.
                    </p>
                    <p class="text-slate-400 text-sm mt-2">
                        Commencez par ajouter un ouvrage au catalogue.
                    </p>
                    <a href="ajouter-ouvrage.php"
                        class="inline-block mt-5 bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-lg text-sm font-medium transition">
                        Ajouter un ouvrage
                    </a>
                </div>
            <?php else: ?>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 p-4 lg:hidden">
                    <?php foreach ($ouvrages as $ouvrage): ?>
                        <article class="border border-slate-200 rounded-xl p-4 hover:shadow-md transition">
                            <div class="flex justify-between items-start gap-3 mb-4">
                                <h3 class="font-bold text-slate-800 text-base break-words">
                                    <?= htmlspecialchars($ouvrage['titre']) ?>
                                </h3>
                                <span class="shrink-0 bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-semibold">
                                    <?= htmlspecialchars((string)$ouvrage['nombre_exemplaires']) ?>
                                </span>
                            </div>
                            <div class="space-y-3 text-sm">
                                <div>
                                    <p class="text-xs text-slate-400">Auteur</p>
                                    <p class="text-slate-700 font-medium break-words">
                                        <?= htmlspecialchars($ouvrage['auteur']) ?>
                                    </p>
                                </div>
                                <div>
                                    <p class="text-xs text-slate-400">ISBN</p>
                                    <p class="text-slate-700 break-all">
                                        <?= htmlspecialchars($ouvrage['isbn']) ?>
                                    </p>
                                </div>
                                <div>
                                    <p class="text-xs text-slate-400">Année de publication</p>
                                    <p class="text-slate-700">
                                        <?= htmlspecialchars((string)($ouvrage['annee_publication'] ?? 'Non précisée')) ?>
                                    </p>
                                </div>
                                <div>
                                    <p class="text-xs text-slate-400">Nombre d'exemplaires</p>
                                    <p class="text-slate-700 font-medium">
                                        <?= htmlspecialchars((string)$ouvrage['nombre_exemplaires']) ?>
                                    </p>
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-2 mt-5 pt-4 border-t border-slate-100">
                                <a href="modifier-ouvrage.php?id=<?= (int)$ouvrage['id'] ?>"
                                    class="text-center bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-2.5 rounded-lg text-sm font-medium transition">
                                    Modifier
                                </a>
                                <form action="supprimer-ouvrage.php" method="POST">
                                    <input type="hidden" name="id"
                                        value="<?= (int)$ouvrage['id'] ?>">
                                    <button type="submit" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet ouvrage ?')"
                                        class="w-full bg-red-600 hover:bg-red-700 text-white px-3 py-2.5 rounded-lg text-sm font-medium transition">
                                        Supprimer
                                    </button>
                                </form>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
        <footer class="text-center text-xs text-slate-400 mt-8">
            Médiathèque — Gestion du catalogue
        </footer>
    </main>
</body>
</html>
