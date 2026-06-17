<?php
    $nombre = $_POST["nombre"] ?? "";
    $correo = $_POST["correo"] ?? "";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post</title>
</head>
<body>
    <h1>DATOS RECIBIDOS POR POST</h1>
    <hr>

    <p><strong>Nombre: </strong><?= $nombre ?></p>
    <p><strong>Correo: </strong><?= $correo ?></p>

    <br>
    <a href="index.php">Volver</a>
</body>
</html>