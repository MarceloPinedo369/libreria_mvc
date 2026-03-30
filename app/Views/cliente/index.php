<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="text-warning">Clientes</h1>
  <a href="<?= BASE_URL ?>cliente/create" class="btn btn-success btn-lg ">
    <i class="bi bi-plus-circle"></i> Nuevo cliente
  </a>
</div>

<!-- BUSCADOR -->
<form method="GET" action="<?= BASE_URL ?>cliente/index" class="mb-3">
  <div class="input-group">
    <input
      type="text"
      name="q"
      class="form-control"
      placeholder="Buscar cliente (nombre, apellido o CI)"
      value="<?= htmlspecialchars($q ?? '') ?>"
    >
    <button class="btn btn-primary">
      <i class="bi bi-search"></i>
    </button>

    <?php if(!empty($q)): ?>
      <a href="<?= BASE_URL ?>cliente/index" class="btn btn-secondary">
        Mostrar todo
      </a>
    <?php endif; ?>
  </div>
</form>
<!-- END BUSCADOR -->

<?php if(empty($clientes)): ?>
    <div class="alert alert-warning">
        Cliente no encontrado
    </div>
<?php endif; ?>

<!-- END MENSAJE -->

<table class="table table-bordered table-hover align-middle">
  <thead class="table-light">
    <tr>
      <th>ID</th>
      <th>Nombre</th>
      <th>Apellido</th>
      <th>CI</th>
      <th>Teléfono</th>
      <th>Dirección</th>
      <th>Email</th>
      <th>Fecha Registro</th>
      <th>Acciones</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach($clientes as $c): ?>
    <tr>
      <td><?= $c['id_cliente'] ?></td>
      <td><?= htmlspecialchars($c['nombre']) ?></td>
      <td><?= htmlspecialchars($c['apellido']) ?></td>
      <td><?= htmlspecialchars($c['ci']) ?></td>
      <td><?= htmlspecialchars($c['telefono']) ?></td>
      <td><?= htmlspecialchars($c['direccion']) ?></td>
      <td><?= htmlspecialchars($c['email']) ?></td>
      <td><?= $c['fecha_registro'] ?></td>
      <td>
        <a href="<?= BASE_URL ?>cliente/edit/<?= $c['id_cliente'] ?>" class="btn btn-sm btn-primary">Editar</a>
        <a href="<?= BASE_URL ?>cliente/delete/<?= $c['id_cliente'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Seguro de eliminar este cliente?')">Eliminar</a>
      </td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>
