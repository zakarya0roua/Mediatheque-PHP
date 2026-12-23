<?php
session_start();


require_once 'config/database.php';

$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (trim($_POST["email"]) === "" || $_POST["password"] === "") {
        $error = "verfier votre email ou mode passe et incorect !";
    } else {
        $slm = $pdo->prepare('SELECT id, nom, email, password_hash from utilisateurs where email = :email');
        $slm->execute([':email' => $_POST["email"]]);
        $user = $slm->fetch();
        if ($user === false) {
            $error = "Identifiants invalides.";
        } else {
            $valid = password_verify($_POST['password'], $user['password_hash']);
            if ($valid === false) {
                $error = "Identifiants invalides.";
            } else {
                $_SESSION["user_id"] = $user['id'];
                header('Location: index.php');
                exit;
            }
        }
    }
}


?>






<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Médiathèque</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-slate-950 flex items-center justify-center px-4">

    <main class="w-full max-w-md bg-slate-900 border border-slate-800 rounded-2xl p-8 shadow-xl">

        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-white">Médiathèque</h1>
            <p class="text-slate-400 mt-2">Connectez-vous à votre compte</p>
        </div>

        <form action="login.php" method="POST" class="space-y-5">

            <div>
                <label for="email" class="block text-sm font-medium text-slate-300 mb-2">
                    Adresse email
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    required
                    placeholder="exemple@email.com"
                    class="w-full rounded-lg bg-slate-800 border border-slate-700 px-4 py-3 text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-slate-300 mb-2">
                    Mot de passe
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                    placeholder="Votre mot de passe"
                    class="w-full rounded-lg bg-slate-800 border border-slate-700 px-4 py-3 text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>

            <button
                type="submit"
                class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-semibold py-3 rounded-lg transition duration-200">
                Se connecter
            </button>
            <p id="error" class="text-red-400">
                <?=  htmlspecialchars($error); ?>
            </p>
        </form>

    </main>

</body>

</html>