<?php 
$isEdit = !empty($cliente); 
$old = $_SESSION['old'] ?? [];
?>

<h1 class="text-warning"><?= $isEdit ? 'Editar' : 'Nuevo' ?> Cliente</h1>

<!-- 🔥 ERROR -->
<?php if (!empty($_SESSION['error'])): ?>
  <div class="alert alert-danger">
    <?= $_SESSION['error'] ?>
  </div>
  <?php unset($_SESSION['error']); ?>
<?php endif; ?>

<form action="<?= BASE_URL ?>cliente/store" method="post" class="mt-3">

  <?php if($isEdit): ?>
    <input type="hidden" name="id_cliente" value="<?= $cliente['id_cliente'] ?>">
  <?php endif; ?>

  <div class="row">
    <div class="col-md-6 mb-3">
      <label>Nombre</label>
      <input class="form-control" name="nombre"
        value="<?= $old['nombre'] ?? ($cliente['nombre'] ?? '') ?>" required>
    </div>

    <div class="col-md-6 mb-3">
      <label>Apellido</label>
      <input class="form-control" name="apellido"
        value="<?= $old['apellido'] ?? ($cliente['apellido'] ?? '') ?>" required>
    </div>
  </div>

  <div class="mb-3">
    <label>CI</label>
    <input class="form-control" name="ci"
      value="<?= $old['ci'] ?? ($cliente['ci'] ?? '') ?>" required>
  </div>

  <div class="mb-3">
    <label>Teléfono</label>
    <input class="form-control" name="telefono"
      value="<?= $old['telefono'] ?? ($cliente['telefono'] ?? '') ?>">
  </div>

  <div class="mb-3">
    <label>Dirección</label>
    <textarea class="form-control" name="direccion"><?= $old['direccion'] ?? ($cliente['direccion'] ?? '') ?></textarea>
  </div>

  <div class="mb-3">
    <label>Email</label>
    <input type="email" class="form-control" name="email"
      value="<?= $old['email'] ?? ($cliente['email'] ?? '') ?>">
  </div>

  <button class="btn btn-primary">
    <?= $isEdit ? 'Actualizar' : 'Guardar' ?>
  </button>

  <a href="<?= BASE_URL ?>cliente/index" class="btn btn-danger">Cancelar</a>

</form>

<?php unset($_SESSION['old']); ?>