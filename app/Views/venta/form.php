<?php if (!empty($_SESSION['error'])): ?>
  <div class="alert alert-danger">
    <?= $_SESSION['error'] ?>
  </div>
<?php unset($_SESSION['error']); endif; ?>

<?php if (!empty($_SESSION['success'])): ?>
  <div class="alert alert-success">
    <?= $_SESSION['success'] ?>
  </div>
<?php unset($_SESSION['success']); endif; ?>

<h1 class="text-warning">Nueva Venta</h1>

<form action="<?= BASE_URL ?>venta/store" method="post">

  <!-- ================= CLIENTE ================= -->
  <div class="mb-3 position-relative">
  <label class="form-label">Cliente</label>

  <input type="hidden" name="id_cliente" id="id_cliente">

  <input type="text"
         id="cliente_input"
         class="form-control"
         placeholder="Escriba nombre, apellido o CI..."
         autocomplete="off"
         required>

  <!-- 🔴 Mensaje de error visual -->
  <div class="invalid-feedback">
    Debe seleccionar un cliente válido.
  </div>

  <div id="cliente_lista"
       class="list-group position-absolute w-100 shadow"
       style="z-index:1000;">
  </div>
</div>

  <!-- ================= DETALLE ================= -->
  <table class="table table-bordered align-middle">
    <thead class="table-light">
      <tr>
        <th>Producto</th>
        <th width="120">Cantidad</th>
        <th width="150">Precio</th>
        <th width="150">Subtotal</th>
        <th width="80">Acción</th>
      </tr>
    </thead>
    <tbody id="detalle-venta">
      <tr>
        <td class="position-relative">
          <input type="hidden" name="productos[]" class="id_producto">

          <input type="text"
                 class="form-control producto_input"
                 placeholder="Buscar libro..."
                 autocomplete="off"
                 required>

          <div class="producto_lista list-group position-absolute w-100 shadow" style="z-index:1000;"></div>
        </td>

        <td>
          <input type="number" name="cantidades[]" class="form-control cantidad" min="1" value="1" required>
        </td>

        <td>
          <input type="number" step="0.01" min="0.01"
       name="precios[]" class="form-control precio" required>

        </td>

        <td>
          <input type="text" class="form-control subtotal" readonly>
        </td>

        <td class="text-center">
          <button type="button" class="btn btn-sm btn-danger btn-remove">&times;</button>
        </td>
      </tr>
    </tbody>
  </table>

  <div class="mb-3 text-end">
    <button type="button" class="btn btn-lg btn-success" id="addRow"> 
      <i class="bi bi-plus-circle"></i> Agregar producto</button>
  </div>

  <div class="mb-3 text-end">
    <strong>Total: </strong><span id="total">0.00</span>
  </div>

  <button type="submit" class="btn btn-primary">Registrar Venta</button>
</form>

<!-- ================= MODAL STOCK ================= -->
<div class="modal fade" id="alertaStockModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-warning">
      <div class="modal-header bg-warning">
        <h5 class="modal-title">⚠️ Alerta de Stock</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        El producto <strong id="nombreProducto"></strong> tiene stock
        <strong id="stockActual"></strong> (mínimo <strong id="stockMinimo"></strong>)
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Entendido</button>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {

  const totalDisplay = document.getElementById('total');
  const modal = new bootstrap.Modal(document.getElementById('alertaStockModal'));

  /* ================= TOTAL ================= */
  function recalcular() {
    let total = 0;
    document.querySelectorAll('.subtotal').forEach(s => {
      total += parseFloat(s.value) || 0;
    });
    totalDisplay.textContent = total.toFixed(2);
  }

  /* ================= CLIENTE ================= */
  const clienteInput = document.getElementById('cliente_input');
  const clienteLista = document.getElementById('cliente_lista');
  const clienteId = document.getElementById('id_cliente');

  clienteInput.addEventListener('input', () => {
    const q = clienteInput.value.trim();
    clienteLista.innerHTML = '';
    if (q.length < 2) return;

    fetch(`<?= BASE_URL ?>venta/buscarCliente?q=${encodeURIComponent(q)}`)
      .then(r => r.json())
      .then(data => {
        data.forEach(c => {
          const item = document.createElement('button');
          item.type = 'button';
          item.className = 'list-group-item list-group-item-action';
          item.textContent = `${c.nombre_completo} (CI: ${c.ci})`;
          item.onclick = () => {
            clienteInput.value = item.textContent;
            clienteId.value = c.id_cliente;
            clienteLista.innerHTML = '';
          };
          clienteLista.appendChild(item);
        });
      });
  });

  /* ================= PRODUCTO ================= */
  function initProducto(row){
    const input = row.querySelector('.producto_input');
    const lista = row.querySelector('.producto_lista');
    const idInput = row.querySelector('.id_producto');
    const precioInput = row.querySelector('.precio');
    const cantidadInput = row.querySelector('.cantidad');
    const subtotalInput = row.querySelector('.subtotal');

    input.addEventListener('input', () => {
      const q = input.value.trim();
      lista.innerHTML = '';
      if (q.length < 2) return;

      fetch(`<?= BASE_URL ?>venta/buscarProducto?q=${encodeURIComponent(q)}`)
        .then(r => r.json())
        .then(data => {
          data.forEach(p => {
            const item = document.createElement('button');
            item.type = 'button';
            item.className = 'list-group-item list-group-item-action';
            item.textContent = `${p.nombre} (Stock: ${p.stock_actual})`;
            item.onclick = () => {
              input.value = p.nombre;
              idInput.value = p.id_producto;
              precioInput.value = p.precio_venta;
              cantidadInput.dispatchEvent(new Event('input'));

              if (p.stock_actual <= p.stock_minimo) {
                document.getElementById('nombreProducto').textContent = p.nombre;
                document.getElementById('stockActual').textContent = p.stock_actual;
                document.getElementById('stockMinimo').textContent = p.stock_minimo;
                modal.show();
              }

              lista.innerHTML = '';
            };
            lista.appendChild(item);
          });
        });
    });

    cantidadInput.addEventListener('input', () => {
      const subtotal = (cantidadInput.value * precioInput.value) || 0;
      subtotalInput.value = subtotal.toFixed(2);
      recalcular();
    });
  }

  document.querySelectorAll('#detalle-venta tr').forEach(initProducto);

  /* ================= FILAS ================= */
  document.getElementById('addRow').addEventListener('click', () => {
    const tbody = document.getElementById('detalle-venta');
    const row = tbody.rows[0].cloneNode(true);
    row.querySelectorAll('input').forEach(i => i.value = '');
    tbody.appendChild(row);
    initProducto(row);
  });

  document.addEventListener('click', e => {
    if (e.target.classList.contains('btn-remove')) {
      const tbody = document.getElementById('detalle-venta');
      if (tbody.rows.length > 1) e.target.closest('tr').remove();
      recalcular();
    }
  });
});

clienteInput.addEventListener('blur', () => {
  if (!clienteId.value) {
    clienteInput.classList.add('is-invalid');
  } else {
    clienteInput.classList.remove('is-invalid');
  }
});

</script>
