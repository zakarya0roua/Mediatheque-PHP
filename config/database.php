<?php
$host = "db";
$dbname = "mediatheque";
$username = "root";
$password = getenv("MYSQL_ROOT_PASSWORD");

$dsn = "mysql:host=" . $host . ";dbname=" . $dbname . ";charset=utf8mb4";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
];


try{
    $pdo = new PDO($dsn, $username, $password, $options);

}catch(PDOException $e){
    error_log($e->getMessage());
    echo("Une erreur est survenue lors de la connexion à la base de données.");
}