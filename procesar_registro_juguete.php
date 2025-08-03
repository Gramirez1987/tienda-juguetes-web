<?php
$conn = new mysqli("localhost", "usuario_mysql", "clave_mysql", "TOYS");

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Recuperar datos del formulario
$nombre = $_POST['nombre'];
$descripcion = $_POST['descripcion'];
$edad = $_POST['edad'];
$precio = $_POST['precio'];
$cantidad = $_POST['cantidad'];

// Insertar juguete
$sql = "INSERT INTO JUGUETES (nombre, descripcion, edad, precio, cantidad) 
        VALUES ('$nombre', '$descripcion', $edad, $precio, $cantidad)";

if ($conn->query($sql) === TRUE) {
    echo "Juguete registrado correctamente.";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
