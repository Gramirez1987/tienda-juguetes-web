<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Carrito de Compras</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
  <h2>Bienvenido, <?php echo $_SESSION['usuario_nombre']; ?></h2>
  <a href="cerrar_sesion.php" class="btn btn-danger mb-3">Cerrar sesión</a>

  <h3>Juguetes disponibles</h3>
  <form action="agregar_carrito.php" method="POST">
    <div class="mb-3">
      <label for="juguete_id" class="form-label">ID del Juguete</label>
      <input type="number" class="form-control" name="juguete_id" required>
    </div>
    <div class="mb-3">
      <label for="cantidad" class="form-label">Cantidad</label>
      <input type="number" class="form-control" name="cantidad" required>
    </div>
    <button type="submit" class="btn btn-success">Agregar al carrito</button>
  </form>

  <hr>
  <h3>Carrito Actual</h3>
  <ul class="list-group">
    <?php
    if (!empty($_SESSION['carrito'])) {
        foreach ($_SESSION['carrito'] as $item) {
            echo "<li class='list-group-item'>Juguete ID: {$item['juguete_id']} - Cantidad: {$item['cantidad']}</li>";
        }
    } else {
        echo "<li class='list-group-item'>El carrito está vacío.</li>";
    }
    ?>
  </ul>
</div>
</body>
</html>
