<?php

function getAllPrets($pdo){
    $ppp = $pdo->query('select * from prets');
    $result = $ppp->fetchAll();
    return $result;
}