<?php
session_start();

$cistella = $_SESSION['cistella'] ?? ['vi' => 0, 'cava' => 0];

$preu_vi = 10;
$preu_cava = 15;

$total = $cistella['vi'] * $preu_vi + $cistella['cava'] * $preu_cava;
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Resum compra</title>
</head>
<body>

<h2>Resum de la compra</h2>

<p>Vi negre: <?php echo $cistella['vi']; ?> unitats</p>
<p>Cava brut: <?php echo $cistella['cava']; ?> unitats</p>

<h3>Total: <?php echo $total; ?> €</h3>

<a href="confirmar.php">Confirmar compra</a>

</body>
</html>
