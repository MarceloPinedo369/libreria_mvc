<?php
$isEdit = !empty($usuario);
?>

<h1 class="text-warning"><?= $isEdit ? 'Editar' : 'Nuevo' ?> Usuario</h1>

<?php if(!empty($_SESSION['error'])): ?>
<div class="alert alert-danger">
    <?= $_SESSION['error'] ?>
</div>
<?php unset($_SESSION['error']); endif; ?>

<?php if(!empty($_SESSION['success'])): ?>
<div class="alert alert-success">
    <?= $_SESSION['success'] ?>
</div>
<?php unset($_SESSION['success']); endif; ?>

<form 
    action="<?= $isEdit 
        ? BASE_URL.'usuario/update/'.$usuario['id_usuario'] 
        : BASE_URL.'usuario/store' ?>" 
    method="post"
>

<?php if($isEdit): ?>
    <input type="hidden" name="id_usuario" value="<?= $usuario['id_usuario'] ?>">
<?php endif; ?>

<div class="mb-3">
    <label class="form-label">Nombre</label>
    <input 
        type="text" 
        name="nombre" 
        class="form-control" 
        value="<?= $usuario['nombre'] ?? '' ?>" 
        required
    >
</div>

<div class="mb-3">
    <label class="form-label">Apellido</label>
    <input 
        type="text" 
        name="apellido" 
        class="form-control" 
        value="<?= $usuario['apellido'] ?? '' ?>" 
        required
    >
</div>

<div class="mb-3">
    <label class="form-label">Email</label>
    <input 
        type="email" 
        name="email" 
        class="form-control" 
        value="<?= $usuario['email'] ?? '' ?>" 
        required
    >
</div>

<div class="mb-3">
  <label class="form-label">
    Contraseña <?= $isEdit ? '(déjala vacía si no deseas cambiarla)' : '' ?>
  </label>

  <div class="input-group password-wrapper">
    <input 
      type="password" 
      name="contrasena" 
      id="password"
      class="form-control"
      <?= $isEdit ? '' : 'required' ?>
    >

    <span class="input-group-text toggle-password" onclick="togglePassword()">
      <i class="bi bi-eye-fill"></i>
    </span>
  </div>
</div>


<div class="mb-3">
    <label class="form-label">Rol</label>
    <select name="rol" class="form-select" required>
        <option value="administrador" <?= ($usuario['rol'] ?? '') === 'administrador' ? 'selected' : '' ?>>
            Administrador
        </option>
        <option value="vendedor" <?= ($usuario['rol'] ?? '') === 'vendedor' ? 'selected' : '' ?>>
            Vendedor
        </option>
        <option value="usuario" <?= ($usuario['rol'] ?? '') === 'usuario' ? 'selected' : '' ?>>
            Usuario
        </option>
    </select>
</div>

<div class="mt-4 d-flex gap-2">
  <button type="submit"
    class="btn btn-primary btn-lg fw-semibold text-light ">
    <?= $isEdit ? 'Actualizar' : 'Guardar' ?>
  </button>

  <a href="<?= BASE_URL ?>usuario/index"
     class="btn btn-danger btn-lg fw-semibold text-light">
     Cancelar
  </a>
</div>


</form>
<script>
function togglePassword() {
  const input = document.getElementById('password');
  const icon = document.querySelector('.toggle-password i');

  if (input.type === 'password') {
    input.type = 'text';
    icon.classList.replace('bi-eye-fill', 'bi-eye-slash-fill');
  } else {
    input.type = 'password';
    icon.classList.replace('bi-eye-slash-fill', 'bi-eye-fill');
  }
}
</script>
