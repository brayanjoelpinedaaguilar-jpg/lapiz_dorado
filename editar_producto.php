<?php
require_once __DIR__ . '/conexion.php';
$bd = conectarBaseDatos();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) { http_response_code(400); exit('ID inválido.'); }

$stmt = $bd->prepare('SELECT * FROM productos WHERE id_producto = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$producto = $stmt->get_result()->fetch_assoc();
if (!$producto) { http_response_code(404); exit('Producto no encontrado.'); }

$categorias = $bd->query('SELECT id_categoria, nombre FROM categorias ORDER BY nombre');
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $pc = filter_var($_POST['precio_compra'] ?? '', FILTER_VALIDATE_FLOAT);
    $pv = filter_var($_POST['precio_venta'] ?? '', FILTER_VALIDATE_FLOAT);
    $stock = filter_var($_POST['stock'] ?? '', FILTER_VALIDATE_INT, ['options'=>['min_range'=>0]]);
    $stockMin = filter_var($_POST['stock_minimo'] ?? '', FILTER_VALIDATE_INT, ['options'=>['min_range'=>0]]);
    $idCat = filter_input(INPUT_POST, 'id_categoria', FILTER_VALIDATE_INT);

    if ($nombre === '' || !$pc || !$pv || $stock === false || $stockMin === false || !$idCat) {
        $error = 'Revisa todos los campos.';
    } else {
        $upd = $bd->prepare(
          'UPDATE productos SET nombre=?, precio_compra=?, precio_venta=?,
           stock=?, stock_minimo=?, id_categoria=? WHERE id_producto=?'
        );
        $upd->bind_param('sddiiii', $nombre, $pc, $pv, $stock, $stockMin, $idCat, $id);
        $upd->execute();
        header('Location: productos.php', true, 303);
        exit;
    }
}
?>

<!doctype html>
<html lang="es">
<head><meta charset="utf-8"><title>Editar producto</title>
<link rel="stylesheet" href="estilos.css"></head>
<body>
<header><h1>El Lápiz Dorado</h1></header>
<main><section>
  <h2>Editar producto #<?= (int)$id ?></h2>
  <?php if ($error): ?><p class="pedido-error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
  <form method="post">
    <label>Nombre <input name="nombre" value="<?= htmlspecialchars($producto['nombre']) ?>" required></label>
    <label>Categoría
      <select name="id_categoria" required>
        <?php foreach ($categorias as $c): ?>
          <option value="<?= (int)$c['id_categoria'] ?>"
            <?= $c['id_categoria'] == $producto['id_categoria'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($c['nombre']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </label>
    <label>Precio compra <input type="number" step="0.01" name="precio_compra"
      value="<?= htmlspecialchars($producto['precio_compra']) ?>" required></label>
    <label>Precio venta <input type="number" step="0.01" name="precio_venta"
      value="<?= htmlspecialchars($producto['precio_venta']) ?>" required></label>
    <label>Stock <input type="number" min="0" name="stock"
      value="<?= (int)$producto['stock'] ?>" required></label>
    <label>Stock mínimo <input type="number" min="0" name="stock_minimo"
      value="<?= (int)$producto['stock_minimo'] ?>" required></label>
    <button type="submit">Actualizar</button>
    <a href="productos.php">Cancelar</a>
  </form>
</section></main>
</body></html>