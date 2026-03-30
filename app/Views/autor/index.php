<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="text-warning">Autores</h1>
  <a href="<?= BASE_URL ?>autor/create" class="btn btn-success btn-lg">
    <i class="bi bi-plus-circle"></i> Nuevo Autor
  </a>
</div>

<!-- BUSCADOR -->
<form method="GET" action="<?= BASE_URL ?>autor/index" class="mb-3">
  <div class="input-group">
    <input
      type="text"
      name="q"
      class="form-control"
      placeholder="Buscar autor"
      value="<?= htmlspecialchars($q ?? '') ?>"
    >
    <button class="btn btn-primary">
      <i class="bi bi-search"></i>
    </button>

    <?php if(!empty($q)): ?>
      <a href="<?= BASE_URL ?>autor/index" class="btn btn-secondary">
        Mostrar todo
      </a>
    <?php endif; ?>
  </div>
</form>
<!-- END BUSCADOR -->

<?php if(empty($autores)): ?>
    <div class="alert alert-warning">
        Autor no encontrado
    </div>
<?php endif; ?>
<!-- END MENSAJE -->

<table class="table table-hover align-middle shadow-sm rounded">
  <thead class="table-secondary">
    <tr>
      <th>ID</th>
      <th>Nombre Completo</th>
      <th>Celular</th>
      <th>Nacionalidad</th>
      <th>Dirección</th>
      <th>Acciones</th>
    </tr>
  </thead>
  <tbody>
    <?php if(!empty($autores)): ?>
      <?php foreach($autores as $a): ?>
        <tr>
          <td><?= $a['id_autor'] ?></td>
          <td><?= htmlspecialchars($a['nombre_autor'].' '.$a['apellido_paterno'].' '.$a['apellido_materno']) ?></td>
          <td><?= htmlspecialchars($a['celular']) ?></td>
          <td><?= htmlspecialchars($a['nacionalidad']) ?></td>
          <td><?= htmlspecialchars($a['direccion']) ?></td>
          <td>
            <a href="<?= BASE_URL ?>autor/edit/<?= $a['id_autor'] ?>" class="btn btn-warning btn-sm">
              <i class="bi bi-pencil-square"></i>
            </a>
            <a href="<?= BASE_URL ?>autor/delete/<?= $a['id_autor'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar autor?')">
              <i class="bi bi-trash"></i>
            </a>
          </td>
        </tr>
      <?php endforeach; ?>
    <?php else: ?>
      <tr><td colspan="6" class="text-center text-muted">No hay autores registrados</td></tr>
    <?php endif; ?>
  </tbody>
</table>
