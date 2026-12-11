// ===== Buscador + filtro (productos.php) =====
const buscador = document.getElementById('buscador');
const filtroCategoria = document.getElementById('filtro-categoria');
const tablaProductos = document.getElementById('tabla-productos');

function filtrarProductos() {
  if (!tablaProductos) return;
  const texto = (buscador?.value || '').toLowerCase();
  const cat = filtroCategoria?.value || '';
  for (const fila of tablaProductos.querySelectorAll('tbody tr')) {
    const coincideTexto = fila.textContent.toLowerCase().includes(texto);
    const coincideCat = cat === '' || fila.dataset.categoria === cat;
    fila.style.display = (coincideTexto && coincideCat) ? '' : 'none';
  }
  // Recordar preferencia con localStorage (requisito del proyecto)
  if (filtroCategoria) {
    localStorage.setItem('papeleria:ultimaCategoria', cat);
  }
}

if (buscador) buscador.addEventListener('input', filtrarProductos);
if (filtroCategoria) {
  filtroCategoria.addEventListener('change', filtrarProductos);
  const ultima = localStorage.getItem('papeleria:ultimaCategoria');
  if (ultima !== null) filtroCategoria.value = ultima;
  filtrarProductos();
}

// ===== Vista previa en tiempo real (nuevo_producto.php) =====
const pc = document.getElementById('precio_compra');
const pv = document.getElementById('precio_venta');
const st = document.getElementById('stock');
const previewGanancia = document.getElementById('preview-ganancia');
const previewLote = document.getElementById('preview-lote');

function actualizarPreview() {
  if (!previewGanancia) return;
  const compra = Number(pc.value) || 0;
  const venta = Number(pv.value) || 0;
  const existencias = Number(st.value) || 0;
  previewGanancia.textContent = (venta - compra).toFixed(2);
  previewLote.textContent = (venta * existencias).toFixed(2);
}
[pc, pv, st].forEach(campo => campo?.addEventListener('input', actualizarPreview));
actualizarPreview();