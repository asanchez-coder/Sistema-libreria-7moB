<?php
function mostrar($texto) { return htmlspecialchars($texto ?? ""); }   
?>
<!DOCTYPE html>
<html lang="es-AR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Alomer · <?= $titulo ?></title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <nav class="menu-gestion">
    <a href="index.html">← Tienda</a>
    <a href="abm_productos.php">Productos</a>
    <a href="abm_clientes.php">Clientes</a>
    <a href="reporte_ventas.php">Reporte de ventas</a>
    <a href="reporte_stock.php">Reporte de stock</a>
  </nav>
  <main class="container gestion">
    <h1><?= $titulo ?></h1>
