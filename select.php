<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Musicas</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Electrolize&family=Outfit:wght@100..900&family=Oxanium:wght@200..800&family=Palette+Mosaic&family=Wellfleet&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="all.css">
</head>
 

<body>
<h5>Sua lista de Músicas!:</h5>

<?php

require_once 'crud.php';

$photo = read($pdo, 'photocard',  'id = ' . $_GET['id']);
if ($photo) {
    echo "Photocard encontrado: ID = " .$photo['id']. 
    ", Membro = " .$photo['membro']. 
    ", Era = ".$photo['era']. 
    ", Versao =" .$photo['versao']. 
    ", Raridade =" .$photo['raridade'].
    ", Oficial =" .$photo['oficial'].
    ", Preco =" .$photo['preco']. 
    ", Imagem = <br><img src='" .$photo['imagem'] ."'>";
} else{
    echo "Photocard não encontrado";
}