<?php

$apprenants = [
    [
        "id" => 1,
        "nom" => "Ahmed",
        "email" => "ahmed@gmail.com",
        "age" => 24,
        "note" => 15,
        "actif" => true
    ],
    [
        "id" => 2,
        "nom" => "Sara",
        "email" => "sara@gmail.com",
        "age" => 22,
        "note" => 18,
        "actif" => true
    ],
    [
        "id" => 3,
        "nom" => "Youssef",
        "email" => "youssef@gmail.com",
        "age" => 26,
        "note" => 9,
        "actif" => false
    ]
];

$total = array_reduce($apprenants, function($acc, $apprenant) {
    return $acc + 1;
}, 0);

echo $total;

$nom= array_map

?>