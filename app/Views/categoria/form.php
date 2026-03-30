<?php 
$isEdit = !empty($categoria); 
$old = $_SESSION['old'] ?? [];
?>

<h1 class="text-warning"><?= $isEdit ? 'Editar' : 'Nueva' ?> Categoría</h1>

<!-- 🔥 ERROR -->
<?php if (!empty($_SESSION['error'])): ?>
  <div class="alert alert-danger">
    <?= $_SESSION['error'] ?>
  </div>
  <?php unset($_SESSION['error']); ?>
<?php endif; ?>

<form action="<?= BASE_URL ?>categoria/store" method="post">

  <?php if($isEdit): ?>
    <input type="hidden" name="id_categoria" value="<?= $categoria['id_categoria'] ?>">
  <?php endif; ?>

  <div class="mb-3">
    <label>Nombre de Categoría</label>
    <input class="form-control" name="nombre_categoria" required
      value="<?= $old['nombre_categoria'] ?? ($categoria['nombre_categoria'] ?? '') ?>">
  </div>

  <div class="mb-3">
    <label>Descripción</label>
    <textarea class="form-control" name="descripcion" rows="3"><?= $old['descripcion'] ?? ($categoria['descripcion'] ?? '') ?></textarea>
  </div>

  <button class="btn btn-primary">
    <?= $isEdit ? 'Actualizar' : 'Guardar' ?>
  </button>

  <a href="<?= BASE_URL ?>categoria/index" class="btn btn-danger">Cancelar</a>

</form>

<?php unset($_SESSION['old']); ?>