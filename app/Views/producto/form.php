<?php $isEdit = isset($producto); ?>
<h1 class="text-warning fw-bold text-shadow">
    <?= $isEdit ? 'Editar Producto' : 'Registrar Nuevo Producto' ?>
</h1>

  <div class="card-body p-4">
    <?php if (!empty($_SESSION['error'])): ?>
  <div class="alert alert-danger">
    <?= $_SESSION['error'] ?>
  </div>
  <?php unset($_SESSION['error']); ?>
<?php endif; ?>
    <form action="<?= BASE_URL ?>producto/store" method="post">
      <?php if($isEdit): ?>
        <input type="hidden" name="id_producto" value="<?= $producto['id_producto'] ?>">
      <?php endif; ?>

      <div class="row g-3">

<?php $old = $_SESSION['old'] ?? []; ?>

<!-- Código de barras -->
<div class="col-md-6">
  <label class="form-label fw-semibold">Código de Barras</label>
  <input type="text" name="codigo_barras" class="form-control shadow-sm"
         value="<?= $old['codigo_barras'] ?? ($producto['codigo_barras'] ?? '') ?>" required>
</div>

<!-- Nombre -->
<div class="col-md-6">
  <label class="form-label fw-semibold">Nombre</label>
  <input type="text" name="nombre" class="form-control shadow-sm"
         value="<?= $old['nombre'] ?? ($producto['nombre'] ?? '') ?>" required>
</div>

<!-- Descripción -->
<div class="col-md-12">
  <label class="form-label fw-semibold">Descripción</label>
  <textarea name="descripcion" class="form-control shadow-sm" rows="2"><?= $old['descripcion'] ?? ($producto['descripcion'] ?? '') ?></textarea>
</div>

<!-- Categoría -->
<div class="col-md-6">
  <label class="form-label fw-semibold">Categoría</label>
  <select name="id_categoria" class="form-select shadow-sm" required>
    <option value="">-- Seleccionar categoría --</option>
    <?php foreach($categorias as $c): ?>
      <option value="<?= $c['id_categoria'] ?>"
        <?= ($old['id_categoria'] ?? ($producto['id_categoria'] ?? '')) == $c['id_categoria'] ? 'selected' : '' ?>>
        <?= htmlspecialchars($c['nombre_categoria']) ?>
      </option>
    <?php endforeach; ?>
  </select>
</div>
        <!-- AUTOR CON BÚSQUEDA -->
        <div class="col-md-6 position-relative">
          <label class="form-label fw-semibold">Autor</label>

          <?php 
$old = $_SESSION['old'] ?? [];
$errorAutor = $_SESSION['error_autor'] ?? null;
unset($_SESSION['error_autor']);
?>

<input type="text"
       id="autor_nombre"
       name="autor_nombre"
       class="form-control shadow-sm <?= $errorAutor ? 'is-invalid' : '' ?>"
       placeholder="Escriba el nombre del autor"
       autocomplete="off"
       value="<?= $old['autor_nombre'] ?? ($producto['nombre_autor'] ?? '') ?>">

<?php if($errorAutor): ?>
    <div class="invalid-feedback">
        <?= $errorAutor ?>
    </div>
<?php endif; ?>

          <input type="hidden"
                 name="id_autor"
                 id="autor_id"
                 value="<?= $producto['id_autor'] ?? '' ?>">

          <ul id="listaAutores"
          class="autocomplete-list position-absolute w-100"></ul>
        </div>

        <!-- Precio Compra -->
<div class="col-md-6">
  <label class="form-label fw-semibold">Precio Compra (Bs)</label>
  <input
      type="number"
      name="precio_compra"
      class="form-control shadow-sm"
      min="0"
      step="0.01"
      required
      value="<?= $producto['precio_compra'] ?? '' ?>"
  >
</div>

<!-- Precio Venta -->
<div class="col-md-6">
  <label class="form-label fw-semibold">Precio Venta (Bs)</label>
  <input
      type="number"
      name="precio_venta"
      class="form-control shadow-sm"
      min="0"
      step="0.01"
      required
      value="<?= $producto['precio_venta'] ?? '' ?>"
  >
</div>

        <!-- Stock actual -->
        <div class="col-md-6">
          <label class="form-label fw-semibold">Stock Actual</label>
          <input type="number" name="stock_actual" class="form-control shadow-sm"
                 value="<?= $producto['stock_actual'] ?? 0 ?>" min="0" required>
        </div>

        <!-- Stock mínimo -->
        <div class="col-md-6">
          <label class="form-label fw-semibold">Stock Mínimo</label>
          <input type="number" name="stock_minimo" class="form-control shadow-sm"
                 value="<?= $producto['stock_minimo'] ?? 0 ?>" min="0" required>
        </div>

        <!-- Estado -->
        <div class="col-md-6">
          <label class="form-label fw-semibold">Estado</label>
          <select name="estado" class="form-select shadow-sm">
            <option value="activo" <?= (isset($producto['estado']) && $producto['estado']=='activo') ? 'selected' : '' ?>>Activo</option>
            <option value="inactivo" <?= (isset($producto['estado']) && $producto['estado']=='inactivo') ? 'selected' : '' ?>>Inactivo</option>
          </select>
        </div>

      </div>

      <div class="text-end mt-4">
        <button type="submit" class="btn btn-primary px-4 shadow-sm">
          <i class="bi bi-save me-1"></i> <?= $isEdit ? 'Actualizar' : 'Guardar' ?>
        </button>
        <a href="<?= BASE_URL ?>producto/index" class="text-light btn btn-danger btn-outline-secondary  px-4 shadow-sm">
          <i class="text-light bi bi-arrow-left me-1"></i> Cancelar
        </a>
      </div>
      
    </form>
  </div>
</div>

<script>
const inputAutor = document.getElementById("autor_nombre");
const listaAutores = document.getElementById("listaAutores");
const autorIdInput = document.getElementById("autor_id");

inputAutor.addEventListener("keyup", function () {
    const texto = this.value.trim();

    if (texto.length < 2) {
        listaAutores.innerHTML = "";
        autorIdInput.value = "";
        return;
    }

    fetch("<?= BASE_URL ?>autor/buscar?q=" + encodeURIComponent(texto))
        .then(res => res.json())
        .then(data => {
            listaAutores.innerHTML = "";

            data.forEach(autor => {
                const li = document.createElement("li");
                li.className = "autocomplete-item";
                li.textContent = autor.nombre_autor;

                li.onclick = () => {
                    inputAutor.value = autor.nombre_autor;
                    autorIdInput.value = autor.id_autor;
                    listaAutores.innerHTML = "";
                };

                listaAutores.appendChild(li);
            });
        });
});
</script>
