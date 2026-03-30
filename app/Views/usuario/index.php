<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="text-warning">Usuarios</h1>
  <a href="<?= BASE_URL ?>usuario/create" class="btn btn-success btn-lg">
    <i class="bi bi-plus-circle"></i> Nuevo usuario
  </a>
</div>

<table class="table table-bordered table-hover align-middle">
  <thead class="table-dark">
    <tr>
      <th>Foto</th>
      <th>ID</th>
      <th>Nombre</th>
      <th>Apellido</th>
      <th>Email</th>
      <th>Rol</th>
      <th>Fecha Registro</th>
      <th>Acciones</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach($usuarios as $u): ?>
    <tr>
      <td class="text-center">
        <?php if(!empty($u['foto'])): ?>
          <img src="<?= BASE_URL ?>public/uploads/usuarios/<?= $u['foto'] ?>"
               class="rounded-circle"
               width="45" height="45"
               style="object-fit:cover">
        <?php else: ?>
          <i class="bi bi-person-circle fs-3 text-muted"></i>
        <?php endif; ?>
      </td>

      <td><?= $u['id_usuario'] ?></td>
      <td><?= htmlspecialchars($u['nombre']) ?></td>
      <td><?= htmlspecialchars($u['apellido']) ?></td>
      <td><?= htmlspecialchars($u['email']) ?></td>
      <td>
        <span class="badge bg-secondary"><?= htmlspecialchars($u['rol']) ?></span>
      </td>
      <td><?= $u['fecha_registro'] ?></td>

      <td>
        <a href="<?= BASE_URL ?>usuario/edit/<?= $u['id_usuario'] ?>"
           class="btn btn-sm btn-primary">
          <i class="bi bi-pencil"></i>
        </a>

        <a href="<?= BASE_URL ?>usuario/perfil/<?= $u['id_usuario'] ?>"
           class="btn btn-sm btn-info">
          <i class="bi bi-person"></i>
        </a>

        <a href="<?= BASE_URL ?>usuario/delete/<?= $u['id_usuario'] ?>"
           class="btn btn-sm btn-danger"
           onclick="return confirm('¿Seguro de eliminar este usuario?')">
          <i class="bi bi-trash"></i>
        </a>
      </td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>
