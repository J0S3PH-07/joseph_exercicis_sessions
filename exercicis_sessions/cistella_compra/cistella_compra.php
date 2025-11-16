<?php
session_start();

if (!isset($_SESSION['cistella'])) {
    $_SESSION['cistella'] = ['vi' => 0, 'cava' => 0];
}

$afegir = $_POST['afegir'];

if ($afegir === "vi") {
    $_SESSION['cistella']['vi'] += (int)$_POST['vi'];
}

if ($afegir === "cava") {
    $_SESSION['cistella']['cava'] += (int)$_POST['cava'];
}

header("Location: index.html");
exit();
?>
