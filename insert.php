<?php
require_once 'crud.php';

$novoPhoto = [
    'membro' => $_POST['membro'],
    'era' =>  $_POST['era'],
    'versao' =>  $_POST['versao'],
    'raridade' =>  $_POST['raridade'],
    'oficial' =>  $_POST['oficial'],
    'preco' =>  $_POST['preco'],
    'imagem' => ''
];

$idPhotoNovo = create($pdo, 'photocard', $novoPhoto);

$tipos_permitidos = ['image/jpeg', 'image/png', 'image/gif'];
if(!in_array($_FILES['arquivo']['type'], $tipos_permitidos)){
    echo "Tipo de arquivo não permitido. Por favor, envie uma imagem JPEG, PNG ou GIF.";
    exit;
}
$tamanho_max = 1 * 1024 * 1024; // 1MB

if ($_FILES['arquivo']['size'] > $tamanho_max){
    exit;
}

$extensao = pathinfo($_FILES['arquivo']['name'], 
PATHINFO_EXTENSION);
$novonome = "imagem_".uniqid().".".$extensao;

$dir = "uploads/";
$caminho = $dir . "$idPhotoNovo/";
$file = $caminho.$novonome;
if (!is_dir($caminho)){
    mkdir($caminho, 0755);
}
if (move_uploaded_file($_FILES['arquivo']
    ['tmp_name'], $file)) {
        $imagemUrl = $file;
        update($pdo, 'photocard', ['imagem'=> $imagemUrl], 
        "id = $idPhotoNovo");
        echo "Photocard inserido com sucesso! ID: $idPhotoNovo";
        echo "<a href='select.php? id=$idPhotoNovo'> Ver Card</a>";
    } else {
        echo "Erro ao enviar a imagem da capa.";
    }
