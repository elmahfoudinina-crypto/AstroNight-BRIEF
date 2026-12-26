<?php
//affichage des seances//
session_start();
require__DIR__.'/../config/database.php';
 $stmt = $pdo->query('SELECT * FROM seances ORDER BY date_seance ASC')
 $seance= $stmt->fetchAll();

$flash=$_SESSION['flash'] ?? null
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Séances - AstroNight</title>
</head>
<body>
    <h1>Séances</h1>


    