<?php
require_once __DIR__ . '/conexion.php';
$bd = conectarBaseDatos();

// Consultas de resumen (una sola ida a la BD)
$totales = $bd->query(
  'SELECT COUNT(*) AS total_productos,
          SUM(CASE WHEN stock <= stock_minimo THEN 1 ELSE 0 END) AS bajo,
          SUM(CASE WHEN stock = 0 THEN 1 ELSE 0 END) AS agotados,
          SUM(precio_venta * stock) AS valor_inventario
   FROM productos'
)->fetch_assoc();

$totalProductos = (int) $totales['total_productos'];
$stockBajo      = (int) $totales['bajo'];
$agotados       = (int) $totales['agotados'];
$valorInventario = (float) ($totales['valor_inventario'] ?? 0);
?>


<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Panel | El Lápiz Dorado</title>
  <link rel="stylesheet" href="estilos.css">
</head>
<body>
  <header>
    <h1>El Lápiz Dorado</h1>
    <p class="tagline">Sistema de control de inventario</p>
    <nav>
      <a href="index.php" class="activo">Inicio</a>
      <a href="productos.php">Productos</a>
      <a href="categorias.php">Categorías</a>
      <a href="nosotros.html">Nosotros</a>
    </nav>
  </header>

  <main>
    <section>
      <h2>Resumen del inventario</h2>
      <div class="tarjetas-resumen">
        <div class="tarjeta">
          <h3>Productos registrados</h3>
          <p class="valor"><?= $totalProductos ?></p>
        </div>
        <div class="tarjeta alerta">
          <h3>Con stock bajo</h3>
          <p class="valor"><?= $stockBajo ?></p>
        </div>
        <div class="tarjeta peligro">
          <h3>Agotados</h3>
          <p class="valor"><?= $agotados ?></p>
        </div>
        <div class="tarjeta">
          <h3>Valor del inventario</h3>
          <p class="valor">$
            
          <?= number_format($valorInventario, 2) ?>
        
        </p>
        </div>
      </div>
      <p style="text-align:center">
        <a href="nuevo_producto.php">+ Registrar nuevo producto</a> ·
        <a href="productos.php">Ver catálogo completo</a>
      </p>
    </section>
  </main>

  <footer><p>Todos derechos reservados | CBTIS 94</p></footer>
</body>
</html>