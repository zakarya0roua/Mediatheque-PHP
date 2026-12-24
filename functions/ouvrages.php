<?php

function getAllOuvrages($pdo){
    $stmt = $pdo->prepare('SELECT * FROM ouvrages');
    $stmt->execute();
    $result = $stmt->fetchAll();
    return $result;
}

function searchOuvrages($pdo, $searchTitre, $searchAuteur){
    $stmt = $pdo->prepare("SELECT * FROM ouvrages WHERE titre LIKE :searchTitre OR auteur LIKE :searchAuteur");
   
    $stmt->execute([
        ':searchTitre' => '%' . $searchTitre . '%', 
        ':searchAuteur' => '%' . $searchAuteur . '%'
    ]);
    $result = $stmt->fetchAll();
    return $result;
}