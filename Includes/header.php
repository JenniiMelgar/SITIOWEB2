<?php
if(!defined('NOMBRE_SITIO')){
    include_once(__DIR__ . '/../Config/config.php');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sitio Web 2</title>
    <link rel="stylesheet" href="<?php echo URL_BASE ?>/Assets/css/bootstrap.min.css" />
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <ul class="nav navbar-nav">
            <li class="nav-item active">
                <a class="nav-link" href="#"><span class="sr-only">Sitio Web</span></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo URL_BASE ?>">Inicio</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo URL_BASE ?>Pages/productos.php">Productos</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo URL_BASE ?>Pages/nosotros.php">Nosotros</a>
            </li>
        </ul>
    </nav>
    <br>
    <div class="container">
        <div class="row">