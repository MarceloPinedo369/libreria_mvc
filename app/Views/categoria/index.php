<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="text-warning">Categorías</h1>
  <a href="<?= BASE_URL ?>categoria/create" class="btn btn-success btn-lg">
    <i class="bi bi-plus-circle"></i> Nueva categoría
  </a>
</div>


<!-- BUSCADOR -->
<form method="GET" action="<?= BASE_URL ?>categoria/index" class="mb-3">
  <div class="input-group">
    <input
      type="text"
      name="q"
      class="form-control"
      placeholder="Buscar categoría"
      value="<?= htmlspecialchars($q ?? '') ?>"
    >
    <button class="btn btn-primary">
      <i class="bi bi-search"></i>
    </button>

    <?php if(!empty($q)): ?>
      <a href="<?= BASE_URL ?>categoria/index" class="btn btn-secondary">
        Mostrar todo
      </a>
    <?php endif; ?>
  </div>
</form>
<!-- END BUSCADOR -->

<?php if(empty($categorias)): ?>
    <div class="alert alert-warning">
        Categoría no encontrada
    </div>
<?php endif; ?>
 
<!-- MENSAJE DE NO ENCONTRADO -->

<table class="table table-bordered table-hover">
  <thead>
    <tr>
      <th>ID</th>
      <th>Nombre de Categoría</th>
      <th>Descripción</th> <!-- agregado -->
      <th>Acciones</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach($categorias as $c): ?>
    <tr>
      <td><?= $c['id_categoria'] ?></td>
      <td><?= htmlspecialchars($c['nombre_categoria']) ?></td>
      <td><?= nl2br(htmlspecialchars($c['descripcion'])) ?></td> <!-- agregado -->
      <td>
        <a href="<?= BASE_URL ?>categoria/edit/<?= $c['id_categoria'] ?>" class="btn btn-sm btn-primary">Editar</a>
        <a href="<?= BASE_URL ?>categoria/delete/<?= $c['id_categoria'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Seguro de eliminar esta categoría?')">Eliminar</a>
      </td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>
