<?php
require_once __DIR__ . '/conexion.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST'); http_response_code(405);
    exit('Usa el botón Eliminar desde el catálogo.');
}
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) { http_response_code(400); exit('ID inválido.'); }

$bd = conectarBaseDatos();
$stmt = $bd->prepare('DELETE FROM productos WHERE id_producto = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
header('Location: productos.php', true, 303);
exit;