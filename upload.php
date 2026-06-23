<?php

header('Content-Type: application/json');

if(!isset($_FILES['archivo'])){
    echo json_encode([
        "success"=>false,
        "mensaje"=>"No se recibió archivo"
    ]);
    exit;
}

$carpeta = "rendicion/";

if(!file_exists($carpeta)){
    mkdir($carpeta, 0755, true);
}

$permitidos = [
    "pdf",
    "mp3",
    "wav",
    "ogg",
    "m4a"
];

$extension = strtolower(
    pathinfo($_FILES["archivo"]["name"], PATHINFO_EXTENSION)
);

if(!in_array($extension, $permitidos)){
    echo json_encode([
        "success"=>false,
        "mensaje"=>"Formato no permitido"
    ]);
    exit;
}

$nombre = time() . "_" . uniqid() . "." . $extension;

$ruta = $carpeta . $nombre;

if(move_uploaded_file($_FILES["archivo"]["tmp_name"], $ruta)){

    $dominio = "https://www.radiooyambaro.com";

    echo json_encode([
        "success"=>true,
        "url"=>$dominio.$ruta
    ]);

}else{

    echo json_encode([
    "success"=>false,
    "mensaje"=>"Error al guardar",
    "archivo" => $_FILES["archivo"]["name"],
    "extension" => $extension,
    "error_php" => $_FILES["archivo"]["error"],
    "tmp_name" => $_FILES["archivo"]["tmp_name"],
    "ruta" => $ruta
]);

}
?>