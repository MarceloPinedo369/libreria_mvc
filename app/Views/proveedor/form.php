<?php $isEdit = !empty($proveedor); ?>
<h1 class="text-warning"><?= $isEdit ? 'Editar' : 'Nuevo' ?> Proveedor</h1>
<!-- 🔴 AQUÍ VA EL BLOQUE DE ERRORES -->
<?php if (!empty($_SESSION['errores'])): ?>
    <div style="color:red; margin-bottom:10px;">
        <ul>
            <?php foreach ($_SESSION['errores'] as $error): ?>
                <li><?= $error ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php unset($_SESSION['errores']); ?>
<?php endif; ?>
<!-- 🔴 FIN BLOQUE ERRORES -->

<form action="<?= BASE_URL ?>proveedor/store" method="post" class="mt-3">
  <?php if ($isEdit): ?>
    <input type="hidden" name="id_proveedor" value="<?= $proveedor['id_proveedor'] ?>">
  <?php endif; ?>

  <div class="row">
    <div class="col-md-6 mb-3">
      <label>Editorial</label>
      <input class="form-control" name="nombre" value="<?= $proveedor['nombre'] ?? '' ?>" required>
    </div>

    <div class="col-md-6 mb-3">
      <label>Contacto/Persona Encargada</label>
      <input class="form-control" name="contacto" value="<?= $proveedor['contacto'] ?? '' ?>" required>
    </div>
  </div>

  <div class="row">
    <div class="col-md-6 mb-3">
      <label>Teléfono/Celular</label>
<input
  class="form-control <?= isset($_SESSION['errores']['telefono']) ? 'is-invalid' : '' ?>"
  name="telefono"
  value="<?= $_SESSION['old']['telefono'] ?? ($proveedor['telefono'] ?? '') ?>"
  pattern="[67][0-9]{7}"
  maxlength="8"
  inputmode="numeric"
>

    </div>

    <div class="col-md-6 mb-3">
      <label>Email</label>
      <input type="email" class="form-control" name="email" value="<?= $proveedor['email'] ?? '' ?>">
    </div>
  </div>

  <div class="mb-3">
    <label>Dirección</label>
    <textarea class="form-control" name="direccion"><?= $proveedor['direccion'] ?? '' ?></textarea>
  </div>

  <button class="btn btn-primary"><?= $isEdit ? 'Actualizar' : 'Guardar' ?></button>
  <a href="<?= BASE_URL ?>proveedor/index" class="btn btn-danger">Cancelar</a>
</form>
