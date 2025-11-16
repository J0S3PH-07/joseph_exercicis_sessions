<?php
session_start();

// Recoger datos del formulario
$user = $_POST['user'];
$pwd = $_POST['pwd'];

// Validación simple: usuario = contraseña
if ($user === $pwd) {
    $_SESSION['user'] = $user;  // Guardar usuario
    header("Location: pagina1.php");
    exit();
} else {
    header("Location: index.html"); // Volver al login
    exit();
}
?>
