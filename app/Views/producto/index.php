<div class="d-flex justify-content-between align-items-center mb-4">
  <h2 class="fw-bold text-warning">📚 Libros</h2>
  <a href="<?= BASE_URL ?>producto/create" class="btn btn-success btn-lg px-3">
    <i class="bi bi-plus-circle me-1"></i> Nuevo Libro
  </a>
</div>

<!-- BUSCADOR -->
<form method="GET" action="<?= BASE_URL ?>producto/index" class="mb-3">
  <div class="input-group">
    <input
      type="text"
      name="q"
      class="form-control"
      placeholder="Buscar por nombre"
      value="<?= htmlspecialchars($q ?? '') ?>"
    >
    <button class="btn btn-primary">
      <i class="bi bi-search"></i>
    </button>

    <?php if(!empty($q)): ?>
      <a href="<?= BASE_URL ?>producto/index" class="btn btn-secondary">
        <i class="bi bi-x-circle"></i> Mostrar todo
      </a>
    <?php endif; ?>
  </div>
</form>

<!-- MENSAJE CUANDO NO ENCUENTRA -->
<?php if(!empty($q) && empty($productos)): ?>
  <div class="alert alert-warning">
    📚 Libro no encontrado
  </div>
<?php endif; ?>

<!-- TABLA REAL -->
<div class="table-responsive shadow-sm rounded">
  <table class="table table-bordered table-hover align-middle mb-0">
    <thead class="table-dark text-center">
      <tr>
        <th>ID</th>
        <th>Código</th>
        <th>Nombre</th>
        <th>Autor</th>
        <th>Descripción</th>
        <th>Categoría</th>
        <th>Precio Compra</th>
        <th>Precio Venta</th>
        <th>Stock Actual</th>
        <th>Stock Mínimo</th>
        <th>Estado</th>
        <th>Acciones</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach($productos as $p): ?>
        <?php
          $stockActual = (int)$p['stock_actual'];
          $stockMinimo = (int)$p['stock_minimo'];
          $estadoStock = $stockActual <= $stockMinimo ? 'Stock Bajo' : 'Disponible';
          $colorEstado = $stockActual <= $stockMinimo ? 'danger' : 'success';

          $autorCompleto = !empty($p['autor'])
              ? $p['autor']
              : 'Sin autor';
        ?>
        <tr class="text-center <?= $stockActual <= $stockMinimo ? 'table-warning' : '' ?>">
          <td><?= $p['id_producto'] ?></td>
          <td><?= htmlspecialchars($p['codigo_barras']) ?></td>
          <td class="fw-semibold"><?= htmlspecialchars($p['nombre']) ?></td>
          <td><?= htmlspecialchars($autorCompleto) ?></td>
          <td><?= htmlspecialchars($p['descripcion']) ?></td>
          <td><?= htmlspecialchars($p['nombre_categoria'] ?? 'Sin categoría') ?></td>
          <td><?= number_format($p['precio_compra'], 2) ?> Bs</td>
          <td><?= number_format($p['precio_venta'], 2) ?> Bs</td>
          <td><?= $stockActual ?></td>
          <td><?= $stockMinimo ?></td>
          <td>
            <span class="badge bg-<?= $colorEstado ?> px-3 py-2 shadow-sm">
              <?= $estadoStock ?>
            </span>
          </td>
          <td>
            <a href="<?= BASE_URL ?>producto/edit/<?= $p['id_producto'] ?>" 
               class="btn btn-sm btn-outline-primary me-1">
               <i class="bi bi-pencil-square"></i>
            </a>
            <a href="<?= BASE_URL ?>producto/delete/<?= $p['id_producto'] ?>" 
               class="btn btn-sm btn-outline-danger"
               onclick="return confirm('¿Seguro de eliminar este producto?')">
               <i class="bi bi-trash"></i>
            </a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<!-- 🔥 PAGINACIÓN PRO -->
<?php if(isset($totalPages) && $totalPages > 1): ?>

<div class="d-flex justify-content-between align-items-center mt-4 flex-wrap">

  <div class="mb-2">
    <small class="text-muted">
      Mostrando <?= $start ?>–<?= $end ?> de <?= $total ?> productos
    </small>
  </div>

  <nav>
    <ul class="pagination mb-0">

      <?php if($page > 1): ?>
        <li class="page-item">
          <a class="page-link"
             href="<?= BASE_URL ?>producto/index?page=<?= $page-1 ?>&q=<?= urlencode($q) ?>">
            «
          </a>
        </li>
      <?php endif; ?>

      <?php
        $range = 2;
        $startPage = max(1, $page - $range);
        $endPage = min($totalPages, $page + $range);
      ?>

      <?php for($i = $startPage; $i <= $endPage; $i++): ?>
        <li class="page-item <?= $i == $page ? 'active' : '' ?>">
          <a class="page-link"
             href="<?= BASE_URL ?>producto/index?page=<?= $i ?>&q=<?= urlencode($q) ?>">
            <?= $i ?>
          </a>
        </li>
      <?php endfor; ?>

      <?php if($page < $totalPages): ?>
        <li class="page-item">
          <a class="page-link"
             href="<?= BASE_URL ?>producto/index?page=<?= $page+1 ?>&q=<?= urlencode($q) ?>">
            »
          </a>
        </li>
      <?php endif; ?>

    </ul>
  </nav>

</div>

<?php endif; ?>

<style>
.table-hover tbody tr:hover {
  background-color: #f3f4f6 !important;
  transition: background-color 0.2s ease-in-out;
}
.table-dark th {
  background-color: #1e2a38 !important;
  color: #f8f9fa;
}
.badge {
  font-size: 0.85rem;
}
.btn-outline-primary:hover, .btn-outline-danger:hover {
  transform: scale(1.05);
  transition: transform 0.2s;
}
.table {
  border-radius: 0.75rem;
  overflow: hidden;
}
</style>