<?php
if (isset($_GET['id'])) {
    $id = $_GET['id'];
} else {
    die("No se ha proporcionado un ID de pizza.");
}
?>

<?php
    require_once("./bbdd.php");

    $message = "";

    try {
    $conecta = new PDO($cadena_conexion, $usuario, $clave);
    $query = 'SELECT nombre, descripcion, precio, imagen FROM pizzas WHERE id = :id';
    $consulta = $conecta->prepare($query);
    $consulta->bindParam(":id", $id);
    $consulta->execute();
    foreach($consulta as $pizza){
        $nombre = $pizza['nombre'];
        $descripcion = $pizza['descripcion'];
        $precio = $pizza['precio'];
        $imagen = $pizza['imagen'];
    }
    } catch (PDOException $e) {
     $message = 'Error conectando a la base de datos: ' . $e->getMessage();
    }
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pizzeria la mia masa - Pizzas</title>
    <style>
        img {
            widht: 150px;
        }
    </style>
</head>
<body>
<?php
    require_once("./menu.php");
?>
<img src="./assets/images/pizzas/<?= htmlspecialchars($imagen) ?>" alt="<?= htmlspecialchars($nombre) ?>">
<h1><?= htmlspecialchars($nombre) ?></h1>
<p><?= htmlspecialchars($descripcion) ?></p>
<p>Precio: <?= htmlspecialchars($precio) ?>€</p>
</body>
</html>