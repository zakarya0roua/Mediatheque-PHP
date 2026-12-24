<?php
session_start();
if (empty($_SESSION["user_id"])) {
    header('Location: login.php');
    exit;
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Médiathèque</title>
</head>

<body>
    <?php
    require_once 'config/database.php';
    require_once 'functions/ouvrages.php';
    require_once 'header.php';

    $ouvrages = getAllOuvrages($pdo);

    foreach ($ouvrages as $ouvrage) {
        echo ($ouvrage['titre'] . '<br>');
    }
    ?>
</body>

</html>