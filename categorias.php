<?php
require_once __DIR__ . '/conexion.php';
$bd = conectarBaseDatos();
$error = '';

// INSERT
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['crear'])) {
    $nombre = trim($_POST['nombre'] ?? '');
    $desc   = trim($_POST['descripcion'] ?? '');
    if ($nombre === '') {
        $error = 'El nombre es obligatorio.';
    } else {
        try {
            $s = $bd->prepare('INSERT INTO categorias (nombre, descripcion) VALUES (?, ?)');
            $s->bind_param('ss', $nombre, $desc);
            $s->execute();
            header('Location: categorias.php', true, 303); exit;
        } catch (mysqli_sql_exception $e) {
            $error = $e->getCode() === 1062
                ? 'Esa categoría ya existe.' : 'Error al guardar.';
        }
    }
}
// DELETE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['eliminar'])) {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    if ($id) {
        try {
            $s = $bd->prepare('DELETE FROM categorias WHERE id_categoria = ?');
            $s->bind_param('i', $id); $s->execute();
            header('Location: categorias.php', true, 303); exit;
        } catch (mysqli_sql_exception $e) {
            $error = 'No se puede eliminar: tiene productos asociados.';
        }
    }
}

$categorias = $bd->query('SELECT id_categoria, nombre, descripcion FROM categorias ORDER BY nombre');
?>

<!doctype html>
<html lang="es">
<head><meta charset="utf-8"><title>Categorías</title>
<link rel="stylesheet" href="estilos.css"></head>
<body>
<header><h1>El Lápiz Dorado</h1>
<nav><a href="index.php">Inicio</a><a href="productos.php">Productos</a>
<a href="categorias.php" class="activo">Categorías</a>
<a href="nosotros.html">Nosotros</a>
</nav></header>

<main>
  <section>
    <h2>Administrar categorías</h2>
    <?php if ($error): ?><p class="pedido-error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
    <form method="post">
      <input type="hidden" name="crear" value="1">
      <label>Nombre <input name="nombre" required maxlength="80"></label>
      <label>Descripción <input name="descripcion" maxlength="200"></label>
      <button type="submit">Agregar categoría</button>
    </form>
  </section>
  <section>
    <table>
      <thead><tr><th>ID</th><th>Nombre</th><th>Descripción</th><th>Acción</th></tr></thead>
      <tbody>
        <?php foreach ($categorias as $c): ?>
        <tr>
          <td><?= (int)$c['id_categoria'] ?></td>
          <td><?= htmlspecialchars($c['nombre']) ?></td>
          <td><?= htmlspecialchars($c['descripcion'] ?? '') ?></td>
          <td>
            <form method="post" style="display:inline"
                  onsubmit="return confirm('¿Eliminar categoría?')">
              <input type="hidden" name="eliminar" value="1">
              <input type="hidden" name="id" value="<?= (int)$c['id_categoria'] ?>">
              <button type="submit">Eliminar</button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </section>
</main>
</body></html>