<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Index</title>
</head>
<body>
    <h1>GET Y POST</h1>
    
    <hr>
    <h2>METODO GET</h2>
    <p>Haga click en el enlace deseado</p>

    <a href="get.php?enlace=Inicio">Inicio</a><br>
    <a href="get.php?enlace=Producto">Productos</a><br>
    <a href="get.php?enlace=Contacto">Contacto</a>

    <hr>
    <h2>METODO POST</h2>
    <form method="POST" action="post.php">
        <label>Nombre: </label>
        <input type="text" name="nombre"><br>
        <label>Correo: </label>
        <input type="email" name="correo"><br>
        <button type="submit">Enviar</button>
    </form>

</body>
</html>