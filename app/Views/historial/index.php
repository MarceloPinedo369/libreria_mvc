<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="text-warning">Movimientos de Inventario</h1>
</div>

<table class="table table-bordered table-hover align-middle">
  <thead class="table-light">
    <tr>
      <th>ID</th>
      <th>Producto</th>
      <th>Usuario</th>
      <th>Stock anterior</th>
      <th>Stock nuevo</th>
      <th>Diferencia</th>
      <th>Motivo</th>
      <th>Fecha</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach($historial as $h): ?>
    <tr>
      <td><?= $h['id_historial'] ?></td>
      <td><?= htmlspecialchars($h['producto']) ?></td>
      <td><?= htmlspecialchars($h['usuario']) ?></td>
      <td><?= $h['stock_anterior'] ?></td>
      <td><?= $h['stock_nuevo'] ?></td>
      <td class="<?= $h['diferencia'] > 0 ? 'text-success' : 'text-danger' ?>">
        <?= $h['diferencia'] > 0 ? '+' : '' ?><?= $h['diferencia'] ?>
      </td>
      <td><?= htmlspecialchars($h['motivo']) ?></td>
      <td><?= $h['fecha_movimiento'] ?></td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>
