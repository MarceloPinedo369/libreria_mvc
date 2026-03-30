<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="text-warning">Ingresos de Inventario</h1>
  <a href="<?= BASE_URL ?>ingresoinventario/create" class="btn btn-success btn-lg">
    <i class="bi bi-plus-circle"></i> Nuevo ingreso</a>
</div>

<table class="table table-bordered table-hover align-middle">
  <thead class="table-light">
    <tr>
      <th>ID</th>
      <th>Producto</th>
      <th>Proveedor</th>
      <th>Usuario</th>
      <th>Cantidad</th>
      <th>Costo Total (Bs)</th>
      <th>Fecha</th>
      <th>Acciones</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach($ingresos as $i): ?>
    <tr>
      <td><?= $i['id_ingreso'] ?></td>
      <td><?= htmlspecialchars($i['nombre_producto']) ?></td>
      <td><?= $i['nombre_proveedor'] ?? '—' ?></td>
      <td><?= htmlspecialchars($i['nombre_usuario']) ?></td>
      <td><?= $i['cantidad'] ?></td>
      <td><?= number_format($i['costo_total'], 2) ?></td>
      <td><?= $i['fecha_ingreso'] ?></td>
      <td>
        <a href="<?= BASE_URL ?>historialstock/index" class="btn btn-sm btn-warning">Ver movimientos</a>

        <a href="<?= BASE_URL ?>ingresoinventario/delete/<?= $i['id_ingreso'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar este ingreso?')">Eliminar</a>
      </td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>
