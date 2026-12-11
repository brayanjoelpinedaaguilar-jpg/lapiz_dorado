<?php
require_once __DIR__ . '/conexion.php';
$bd = conectarBaseDatos();

$sql = 'SELECT p.id_producto, p.codigo, p.nombre, p.precio_compra,
               p.precio_venta, p.stock, p.stock_minimo,
               c.nombre AS categoria
        FROM productos p
        INNER JOIN categorias c ON c.id_categoria = p.id_categoria
        ORDER BY p.nombre';
$productos = $bd->query($sql);
$categorias = $bd->query('SELECT id_categoria, nombre FROM categorias ORDER BY nombre');
?>

<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Productos | El Lápiz Dorado</title>
  <link rel="stylesheet" href="estilos.css">
</head>
<body>
  <header>
    <h1>El Lápiz Dorado</h1>
    <nav>
      <a href="index.php">Inicio</a>
      <a href="productos.php" class="activo">Productos</a>
      <a href="categorias.php">Categorías</a>
      <a href="nosotros.html">Nosotros</a>
    </nav>
  </header>

  <main>
    <section>
      <h2>Catálogo de productos</h2>

      <div class="barra-herramientas">
        <input type="search" id="buscador" placeholder="Buscar por nombre o código...">
        <select id="filtro-categoria">
          <option value="">Todas las categorías</option>

          <?php foreach ($categorias as $cat): ?>
            <option value="<?= htmlspecialchars($cat['nombre']) ?>">
              <?= htmlspecialchars($cat['nombre']) ?>
            </option>
          <?php endforeach; ?>

        </select>
        <a href="nuevo_producto.php" class="btn-primario">+ Nuevo producto</a>
      </div>

      <table id="tabla-productos">
        <thead>
          <tr>
            <th>Código</th><th>Producto</th><th>Categoría</th>
            <th>P. Compra</th><th>P. Venta</th>
            <th>Stock</th><th>Stock Mín.</th><th>Estado</th>
            <th>Valor total</th><th>Acciones</th>
          </tr>
        </thead>
        <tbody>

        <?php foreach ($productos as $p):
          $estado = 'ok'; $texto = 'Disponible'; $clase = '';
          if ((int)$p['stock'] === 0) { $estado='agotado'; $texto='Agotado'; $clase='stock-agotado'; }
          elseif ((int)$p['stock'] <= (int)$p['stock_minimo']) { $estado='bajo'; $texto='Stock bajo'; $clase='stock-bajo'; }
          $valorTotal = (float)$p['precio_venta'] * (int)$p['stock'];
        ?>

          <tr class="<?= $clase ?>"
              data-categoria="<?= htmlspecialchars($p['categoria']) ?>">
            <td><?= htmlspecialchars($p['codigo']) ?></td>
            <td><?= htmlspecialchars($p['nombre']) ?></td>
            <td><?= htmlspecialchars($p['categoria']) ?></td>
            <td>$<?= number_format((float)$p['precio_compra'], 2) ?></td>
            <td>$<?= number_format((float)$p['precio_venta'], 2) ?></td>
            <td><?= (int)$p['stock'] ?></td>
            <td><?= (int)$p['stock_minimo'] ?></td>
            <td><span class="badge badge-<?= $estado ?>"><?= $texto ?></span></td>
            <td>$<?= number_format($valorTotal, 2) ?></td>
            <td>
              
              <a href="editar_producto.php?id=<?= (int)$p['id_producto'] ?>">Editar</a> ·
              <form action="eliminar_producto.php" method="post" style="display:inline"
                    onsubmit="return confirm('¿Eliminar este producto?')">
                <input type="hidden" name="id" value="<?= (int)$p['id_producto'] ?>">
                <button type="submit">Eliminar</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </section>
  </main>

  <footer><p>Todos derechos reservados | CBTIS 94</p></footer>
  <script src="script.js"></script>
</body>
</html>