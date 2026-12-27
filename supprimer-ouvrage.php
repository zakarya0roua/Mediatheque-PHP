<?php
session_start();

if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once 'config/database.php';


$id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}
if (!$id || $id < 1) {
    header('Location: ouvrages.php');
    exit;
}
$stmt = $pdo->prepare('SELECT * FROM ouvrages WHERE id = :id');
$stmt->execute([':id' => $id]);
$ouvrage = $stmt->fetch();

if (!$ouvrage) {
    header('Location: index.php');
    exit;
}
$stmt = $pdo->prepare('DELETE FROM ouvrages WHERE id = :id;');
$stmt->execute([
    ':id' => $id
]);
header('Location: index.php');
exit;

?>


