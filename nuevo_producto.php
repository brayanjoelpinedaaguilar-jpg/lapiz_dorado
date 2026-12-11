<?php
require_once __DIR__ . '/conexion.php';
$bd = conectarBaseDatos();
$categorias = $bd->query('SELECT id_categoria, nombre FROM categorias ORDER BY nombre');
$error = ''; $exito = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $codigo    = trim($_POST['codigo'] ?? '');
    $nombre    = trim($_POST['nombre'] ?? '');
    $pc        = filter_var($_POST['precio_compra'] ?? '', FILTER_VALIDATE_FLOAT);
    $pv        = filter_var($_POST['precio_venta'] ?? '', FILTER_VALIDATE_FLOAT);
    $stock     = filter_var($_POST['stock'] ?? '', FILTER_VALIDATE_INT, ['options'=>['min_range'=>0]]);
    $stockMin  = filter_var($_POST['stock_minimo'] ?? '', FILTER_VALIDATE_INT, ['options'=>['min_range'=>0]]);
    $idCat     = filter_input(INPUT_POST, 'id_categoria', FILTER_VALIDATE_INT);

    if ($codigo === '' || $nombre === '' || !$pc || !$pv || $stock === false
        || $stockMin === false || !$idCat) {
        $error = 'Todos los campos son obligatorios y deben ser válidos.';
    } elseif ($pv < $pc) {
        $error = 'El precio de venta no puede ser menor al de compra.';
    } else {
        try {
            $stmt = $bd->prepare(
              'INSERT INTO productos
               (codigo,nombre,precio_compra,precio_venta,stock,stock_minimo,id_categoria)
               VALUES (?,?,?,?,?,?,?)'
            );
            $stmt->bind_param('ssddiii', $codigo, $nombre, $pc, $pv, $stock, $stockMin, $idCat);
            $stmt->execute();
            $exito = 'Producto registrado correctamente.';
        } catch (mysqli_sql_exception $e) {
            $error = $e->getCode() === 1062
                ? 'El código ya existe. Usa otro SKU.'
                : 'No se pudo guardar el producto.';
        }
    }
}
?>



<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Nuevo producto | El Lápiz Dorado</title>
  <link rel="stylesheet" href="estilos.css">
</head>
<body>
  <header><h1>El Lápiz Dorado</h1>
    <nav><a href="index.php">Inicio</a><a href="productos.php">Productos</a></nav>
  </header>
  <main>
    <section>
      <h2>Registrar nuevo producto</h2>

      <?php if ($error): ?><p class="pedido-error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
      <?php if ($exito): ?><p class="pedido-exito"><?= htmlspecialchars($exito) ?></p><?php endif; ?>

      <form method="post" action="nuevo_producto.php">
        <label>Código/SKU <input name="codigo" required maxlength="30"></label>
        <label>Nombre <input name="nombre" required maxlength="120"></label>
        <label>Categoría
          <select name="id_categoria" required>
            <option value="">— Selecciona —</option>

            <?php foreach ($categorias as $c): ?>
              <option value="<?= (int)$c['id_categoria'] ?>"><?= htmlspecialchars($c['nombre']) ?></option>
            <?php endforeach; ?>
            
          </select>
        </label>
        <label>Precio compra <input type="number" step="0.01" min="0" name="precio_compra" id="precio_compra" required></label>
        <label>Precio venta  <input type="number" step="0.01" min="0" name="precio_venta" id="precio_venta" required></label>
        <label>Existencias   <input type="number" min="0" name="stock" id="stock" required></label>
        <label>Stock mínimo  <input type="number" min="0" name="stock_minimo" required></label>

        <p>Ganancia unitaria: $<span id="preview-ganancia">0.00</span></p>
        <p>Valor del lote:   $<span id="preview-lote">0.00</span></p>

        <button type="submit">Guardar producto</button>
        <a href="productos.php">Cancelar</a>
      </form>
    </section>
  </main>
  <script src="script.js"></script>
</body>
</html>