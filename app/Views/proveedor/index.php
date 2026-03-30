<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="text-warning">Proveedores</h1>
  <a href="<?= BASE_URL ?>proveedor/create" class="btn btn-success btn-lg">
    <i class="bi bi-plus-circle"></i> Nuevo proveedor</a>
</div>

<!-- BUSCADOR -->
<form method="GET" action="<?= BASE_URL ?>proveedor/index" class="mb-3">
  <div class="input-group">
    <input
      type="text"
      name="q"
      class="form-control"
      placeholder="Buscar proveedor"
      value="<?= htmlspecialchars($q ?? '') ?>"
    >
    <button class="btn btn-primary">
      <i class="bi bi-search"></i>
    </button>

    <?php if(!empty($q)): ?>
      <a href="<?= BASE_URL ?>proveedor/index" class="btn btn-secondary">
        <i class="bi bi-x-circle"></i> Mostrar todo
      </a>
    <?php endif; ?>
  </div>
</form>
<!-- END BUSCADOR -->

<!-- MENSAJE SI NO HAY RESULTADOS -->
<?php if(empty($proveedores)): ?>
  <div class="alert alert-warning">
    <i class="bi bi-exclamation-triangle"></i>
    No se encontraron proveedores.
  </div>
<?php endif; ?>
<!-- END MENSAJE SI NO HAY RESULTADOS -->

<table class="table table-bordered table-hover align-middle">
  <thead class="table-light">
    <tr>
      <th>ID</th>
      <th>Editorial</th>
      <th>Contacto</th>
      <th>Teléfono</th>
      <th>Email</th>
      <th>Dirección</th>
      <th>Acciones</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach($proveedores as $p): ?>
    <tr>
      <td><?= $p['id_proveedor'] ?></td>
      <td><?= htmlspecialchars($p['nombre']) ?></td>
      <td><?= htmlspecialchars($p['contacto']) ?></td>
      <td><?= htmlspecialchars($p['telefono']) ?></td>
      <td><?= htmlspecialchars($p['email']) ?></td>
      <td><?= htmlspecialchars($p['direccion']) ?></td>
      <td>
        <a href="<?= BASE_URL ?>proveedor/edit/<?= $p['id_proveedor'] ?>" class="btn btn-sm btn-primary">Editar</a>
        <a href="<?= BASE_URL ?>proveedor/delete/<?= $p['id_proveedor'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Seguro que deseas eliminar este proveedor?')">Eliminar</a>
      </td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>
