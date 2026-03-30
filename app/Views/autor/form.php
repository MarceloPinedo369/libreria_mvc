<?php 
$isEdit = !empty($autor); 
$old = $_SESSION['old'] ?? [];
?>

<h1 class="text-warning"><?= $isEdit ? 'Editar Autor' : 'Nuevo Autor' ?></h1>

<!-- 🔥 MENSAJE DE ERROR -->
<?php if (!empty($_SESSION['error'])): ?>
  <div class="alert alert-danger">
    <?= $_SESSION['error'] ?>
  </div>
  <?php unset($_SESSION['error']); ?>
<?php endif; ?>

<form action="<?= BASE_URL ?>autor/store" method="post" class="mt-3">

  <?php if($isEdit): ?>
    <input type="hidden" name="id_autor" value="<?= $autor['id_autor'] ?>">
  <?php endif; ?>

  <div class="row">

    <!-- Nombre -->
    <div class="col-md-4 mb-3">
      <label>Nombre</label>
      <input type="text" name="nombre_autor" class="form-control"
        value="<?= $old['nombre_autor'] ?? ($autor['nombre_autor'] ?? '') ?>" required>
    </div>

    <!-- Apellido Paterno -->
    <div class="col-md-4 mb-3">
      <label>Apellido Paterno</label>
      <input type="text" name="apellido_paterno" class="form-control"
        value="<?= $old['apellido_paterno'] ?? ($autor['apellido_paterno'] ?? '') ?>" required>
    </div>

    <!-- Apellido Materno -->
    <div class="col-md-4 mb-3">
      <label>Apellido Materno</label>
      <input type="text" name="apellido_materno" class="form-control"
        value="<?= $old['apellido_materno'] ?? ($autor['apellido_materno'] ?? '') ?>">
    </div>

  </div>

  <div class="row">

    <!-- Celular -->
    <div class="col-md-4 mb-3">
      <label>Celular</label>
      <input type="text" name="celular" class="form-control"
        value="<?= $old['celular'] ?? ($autor['celular'] ?? '') ?>">
    </div>

    <!-- Nacionalidad -->
    <div class="col-md-4 mb-3">
      <label>Nacionalidad</label>
      <input type="text" name="nacionalidad" class="form-control"
        value="<?= $old['nacionalidad'] ?? ($autor['nacionalidad'] ?? '') ?>">
    </div>

    <!-- Dirección -->
    <div class="col-md-4 mb-3">
      <label>Dirección</label>
      <input type="text" name="direccion" class="form-control"
        value="<?= $old['direccion'] ?? ($autor['direccion'] ?? '') ?>">
    </div>

  </div>

  <button type="submit" class="btn btn-primary">
    <?= $isEdit ? 'Actualizar' : 'Guardar' ?>
  </button>

  <a href="<?= BASE_URL ?>autor/index" class="btn btn-danger">Cancelar</a>

</form>

<!-- 🔥 LIMPIAR DATOS -->
<?php unset($_SESSION['old']); ?>