<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="text-warning">Ventas</h1>
  <a href="<?= BASE_URL ?>venta/create" class="btn btn-success btn-lg">
    <i class="bi bi-plus-circle"></i> Nueva venta</a>
</div>

<?php if(!empty($_SESSION['error'])): ?>
<div class="alert alert-warning">
    <?= $_SESSION['error'] ?>
</div>
<?php unset($_SESSION['error']); endif; ?>

<!-- BUSCADOR -->
<form method="GET" action="<?= BASE_URL ?>venta/index" class="mb-3">
  <div class="input-group">
    <input
      type="text"
      name="q"
      class="form-control"
      placeholder="Buscar por cliente o fecha"
      value="<?= htmlspecialchars($q ?? '') ?>"
    >
    <button class="btn btn-primary">
      <i class="bi bi-search"></i>
    </button>

    <?php if(!empty($q)): ?>
      <a href="<?= BASE_URL ?>venta/index" class="btn btn-secondary">
        <i class="bi bi-x-circle"></i> Mostrar todo
      </a>
    <?php endif; ?>
  </div>
</form>

<!-- MENSAJE SI NO HAY RESULTADOS -->
<?php if(empty($ventas)): ?>
  <div class="alert alert-warning">
    <i class="bi bi-exclamation-triangle"></i>
    No se encontraron ventas.
  </div>
<?php endif; ?>
<!-- END MENSAJE SI NO HAY RESULTADOS -->

<table class="table table-bordered table-hover">
  <thead>
    <tr>
      <th>ID</th>
      <th>Fecha</th>
      <th>Cliente</th>
      <th>Usuario</th>
      <th>Total</th>
      <th>Estado</th>
      <th>Acciones</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach($ventas as $v): ?>
    <tr>
      <td><?= $v['id_venta'] ?></td>
      <td><?= $v['fecha_venta'] ?></td>
      <td><?= $v['cliente_nombre'].' '.$v['cliente_apellido'] ?></td>
      <td><?= $v['usuario_nombre'].' '.$v['usuario_apellido'] ?></td>
      <td><?= number_format($v['total_venta'], 2) ?></td>
      <td><span class="badge bg-<?= $v['estado']=='activo'?'success':'secondary' ?>"><?= $v['estado'] ?></span></td>
      <td>
        <a href="<?= BASE_URL ?>venta/show/<?= $v['id_venta'] ?>" class="btn btn-sm btn-info">Ver Detalle</a>
      </td>
    </tr>
    <?php endforeach; ?>
  </tbody>
  
</table>
