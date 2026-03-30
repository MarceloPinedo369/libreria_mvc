<h3>Detalle de Venta #<?= $venta['id_venta'] ?></h3>
<p><strong>Fecha:</strong> <?= $venta['fecha_venta'] ?></p>
<p><strong>Total:</strong> <?= number_format($venta['total_venta'], 2) ?></p>
<p><strong>Estado:</strong> <?= $venta['estado'] ?></p>

<table class="table table-bordered">
  <thead>
    <tr>
      <th>Producto</th>
      <th>Cantidad</th>
      <th>Precio Unitario</th>
      <th>Subtotal</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach($detalles as $d): ?>
    <tr>
      <td><?= $d['nombre'] ?></td>
      <td><?= $d['cantidad'] ?></td>
      <td><?= number_format($d['precio_unitario'],2) ?></td>
      <td><?= number_format($d['subtotal'],2) ?></td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>
