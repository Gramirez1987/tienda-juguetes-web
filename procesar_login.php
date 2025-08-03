<?php
session_start();

// Conectar a la base de datos
$conn = new mysqli("localhost", "usuario_mysql", "clave_mysql", "TOYS");

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Capturar datos
$email = $_POST['email'];
$password = $_POST['password'];

// Verificar usuario
$sql = "SELECT * FROM USUARIOS WHERE email = '$email'";
$result = $conn->query($sql);

if ($result->num_rows == 1) {
    $usuario = $result->fetch_assoc();

    // Verificar contraseña
    if (password_verify($password, $usuario['contraseña'])) {
        $_SESSION['usuario_id'] = $usuario['ID'];
        $_SESSION['usuario_nombre'] = $usuario['nombre'];
        $_SESSION['carrito'] = []; // Iniciar carrito vacío
        header("Location: carrito.php");
    } else {
        echo "Contraseña incorrecta.";
    }
} else {
    echo "Correo no encontrado.";
}

$conn->close();
?>
