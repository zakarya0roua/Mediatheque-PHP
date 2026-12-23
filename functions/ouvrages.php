<?php

function getAllOuvrages($pdo){
    $stmt = $pdo->query('SELECT * FROM ouvrages');
    $result = $stmt->fetchAll();
    return $result;
}