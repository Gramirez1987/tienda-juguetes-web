<?php
// Conexión a la base de datos
$conn = new mysqli("localhost", "usuario_mysql", "clave_mysql", "TOYS");

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Recuperar datos del formulario
$nombre = $_POST['nombre'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_BCRYPT); // encriptar contraseña
$direccion = $_POST['direccion'];
$telefono = $_POST['telefono'];

// Insertar en la base de datos
$sql = "INSERT INTO USUARIOS (nombre, email, contraseña, direccion, telefono) 
        VALUES ('$nombre', '$email', '$password', '$direccion', '$telefono')";

if ($conn->query($sql) === TRUE) {
    echo "Usuario registrado con éxito.";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
