<?php $isEdit = !empty($ingreso ?? null); ?>

<h1 class="text-warning"><?= $isEdit ? 'Editar' : 'Nuevo' ?> Ingreso de Inventario</h1>

<form action="<?= BASE_URL ?>ingresoinventario/store" method="post" class="mt-3">

<?php if($isEdit): ?>
<input type="hidden" name="id_ingreso" value="<?= $ingreso['id_ingreso'] ?>">
<?php endif; ?>

<div class="row">

    <!-- PRODUCTO -->
    <div class="col-md-6 mb-3">
        <label>Libro</label>
        <input type="text" id="productoInput" class="form-control" placeholder="Escriba el libro..." autocomplete="off">
        <input type="hidden" name="id_producto" id="productoId">
        <div id="productoResultados" class="list-group"></div>
    </div>

    <!-- PROVEEDOR -->
    <div class="col-md-6 mb-3">
        <label>Proveedor</label>
        <input type="text" id="proveedorInput" class="form-control" placeholder="Escriba proveedor..." autocomplete="off">
        <input type="hidden" name="id_proveedor" id="proveedorId">
        <div id="proveedorResultados" class="list-group"></div>
    </div>

</div>

<div class="row">

    <div class="col-md-4 mb-3">
        <label>Cantidad ingresada</label>
        <input type="number" min="1" class="form-control" name="cantidad" id="cantidadInput" required>
    </div>

    <div class="col-md-4 mb-3">
        <label>Precio compra</label>
        <input type="number" step="0.01" class="form-control" id="precioCompra" readonly>
    </div>

    <div class="col-md-4 mb-3">
        <label>Costo total</label>
        <input type="number" step="0.01" class="form-control" name="costo_total" id="costoTotal" readonly>
    </div>

</div>

<button class="btn btn-primary">Guardar</button>
<a href="<?= BASE_URL ?>ingresoinventario/index" class="btn btn-danger">Cancelar</a>

</form>

<script>
const productoInput = document.getElementById('productoInput');
const productoResultados = document.getElementById('productoResultados');
const productoId = document.getElementById('productoId');

const proveedorInput = document.getElementById('proveedorInput');
const proveedorResultados = document.getElementById('proveedorResultados');
const proveedorId = document.getElementById('proveedorId');

const cantidadInput = document.getElementById('cantidadInput');
const precioCompra = document.getElementById('precioCompra');
const costoTotal = document.getElementById('costoTotal');

/* ===========================
   PRODUCTO AUTOCOMPLETE
=========================== */

productoInput.addEventListener('keyup', async () => {

    const q = productoInput.value;

    if(q.length < 2){
        productoResultados.innerHTML = '';
        return;
    }

    const res = await fetch(`<?= BASE_URL ?>ingresoinventario/buscarProducto?q=${q}`);
    const data = await res.json();

    productoResultados.innerHTML = '';

    data.forEach(p => {

        const item = document.createElement('a');
        item.classList.add('list-group-item','list-group-item-action');
        item.textContent = `${p.nombre} (Stock: ${p.stock_actual})`;

        item.onclick = () => {
            productoInput.value = p.nombre;
            productoId.value = p.id_producto;
            precioCompra.value = p.precio_venta;

            productoResultados.innerHTML = '';
        };

        productoResultados.appendChild(item);
    });

});

/* ===========================
   PROVEEDOR AUTOCOMPLETE
=========================== */

proveedorInput.addEventListener('keyup', async () => {

    const q = proveedorInput.value;

    if(q.length < 2){
        proveedorResultados.innerHTML = '';
        return;
    }

    const res = await fetch(`<?= BASE_URL ?>ingresoinventario/buscarProveedor?q=${q}`);
    const data = await res.json();

    proveedorResultados.innerHTML = '';

    data.forEach(p => {

        const item = document.createElement('a');
        item.classList.add('list-group-item','list-group-item-action');
        item.textContent = p.nombre;

        item.onclick = () => {
            proveedorInput.value = p.nombre;
            proveedorId.value = p.id_proveedor;
            proveedorResultados.innerHTML = '';
        };

        proveedorResultados.appendChild(item);
    });

});

/* ===========================
   CALCULO AUTOMATICO
=========================== */

cantidadInput.addEventListener('input', () => {

    const cant = parseFloat(cantidadInput.value || 0);
    const precio = parseFloat(precioCompra.value || 0);

    costoTotal.value = (cant * precio).toFixed(2);
});
</script>
