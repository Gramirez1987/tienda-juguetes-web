<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.html");
    exit();
}

$juguete_id = $_POST['juguete_id'];
$cantidad = $_POST['cantidad'];

// Añadir al carrito (usando la sesión)
$_SESSION['carrito'][] = [
    'juguete_id' => $juguete_id,
    'cantidad' => $cantidad
];

header("Location: carrito.php");
?>
