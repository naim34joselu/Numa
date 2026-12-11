
<?php

$nombre = $_POST['nombre'];
$apellido = $_POST['apellido'];
$email = $_POST['email'];
$mueble_datos = $_POST['pedido-select'];

$muebles = [
    1 => "silla",
    2 => "Sillón",
    3 => "Armario",
    4 => "Estante",
    5 => "Vitrina",
    6 => "Puerta"
];

$nombre_mueble = $muebles[$mueble_datos];


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>registro confirmado</title>
<link 
      rel="shortcut icon"
      href="imgWeb/logoNuevo.jpeg"
      type="image/x-icon"/>
    <link</head>
<body>
    <div>
    <h1>Su pedido de <?php echo $nombre_mueble?> se ha completado correctamete</h1>

    </div>
</body>
</html>
<style>
    body{
        background-color: #f2e5d8;
    }
    div{
        width: 100%;
        text-align: center;
    }
    h1{
        color: #3b2923;
        margin-top: 100px;
    }
</style>