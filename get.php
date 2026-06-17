<?php
    $enlace = $_GET["enlace"] ?? "No fue definido";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Get</title>
</head>
<body>
    <h1>DATOS RECIBIDOS POR EL GET</h1>
    <hr>
    <p>Sección seleccionada: <strong><?= $enlace ?></strong></p>


    <br><br>
    <a href="index.php">Volver</a>
</body>
</html>