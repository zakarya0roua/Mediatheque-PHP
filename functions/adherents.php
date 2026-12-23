<?php


function getAllAdherents($pdo){
    $sss = $pdo->query('select * from adherents');
    $result = $sss->fetchAll();
    return $result;
}