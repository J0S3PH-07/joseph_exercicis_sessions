<?php
session_start();

// Si no hay sesión vuelve al login
if (!isset($_SESSION['user'])) {
    header("Location: index.html");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Página 2</title>
</head>
<body>

<h3>Usuari: <?php echo $_SESSION['user']; ?></h3>

<h1>Bienvenido a la Página 2</h1>

<a href="pagina1.php">Volver a Página 1</a>

</body>
</html>
