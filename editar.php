<?php
include 'conexion.php';

// Obtener los datos actuales del producto seleccionado
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $resultado = mysqli_query($conn, "SELECT * FROM productos WHERE id = $id");
    $producto = mysqli_fetch_assoc($resultado);
}

// Lógica para ACTUALIZAR el producto
if (isset($_POST['actualizar'])) {
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $precio = $_POST['precio'];
    $cantidad = $_POST['cantidad'];

    $sql = "UPDATE productos SET nombre='$nombre', precio='$precio', cantidad='$cantidad' WHERE id=$id";
    if (mysqli_query($conn, $sql)) {
        header("Location: index.php"); // Regresa a la lista principal
    } else {
        echo "Error al actualizar: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Producto</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        input { margin: 5px; padding: 8px; display: block; }
    </style>
</head>
<body>

    <h2>Editar Producto</h2>
    <form action="editar.php" method="POST">
        <input type="hidden" name="id" value="<?php echo $producto['id']; ?>">
        
        <label>Nombre:</label>
        <input type="text" name="nombre" value="<?php echo $producto['nombre']; ?>" required>
        
        <label>Precio:</label>
        <input type="number" step="0.01" name="precio" value="<?php echo $producto['precio']; ?>" required>
        
        <label>Cantidad:</label>
        <input type="number" name="cantidad" value="<?php echo $producto['cantidad']; ?>" required>
        
        <button type="submit" name="actualizar">Actualizar Cambios</button>
        <a href="index.php">Cancelar</a>
    </form>

</body>
</html>