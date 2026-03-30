<div class="reporte">

<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="text-warning"><i class="text-danger bi bi-graph-up"></i> Reporte de Ventas</h1>
</div>

<form method="GET" action="<?= BASE_URL ?>reporte/index" class="row g-3 align-items-end mb-4">
  <div class="col-md-3">
    <label>Tipo de reporte</label>
    <select name="filtro" class="form-select" id="filtroSelect">
      <option value="dia" <?= $filtro=='dia'?'selected':'' ?>>Por Día</option>
      <option value="mes" <?= $filtro=='mes'?'selected':'' ?>>Por Mes</option>
      <option value="anio" <?= $filtro=='anio'?'selected':'' ?>>Por Año</option>
      <option value="rango" <?= $filtro=='rango'?'selected':'' ?>>Por Rango de Fechas</option>
    </select>
  </div>

  <div class="col-md-3 rango-fechas <?= $filtro=='rango'?'':'d-none' ?>">
    <label>Desde</label>
    <input type="date" name="desde" class="form-control" value="<?= htmlspecialchars($desde) ?>">
  </div>
  <div class="col-md-3 rango-fechas <?= $filtro=='rango'?'':'d-none' ?>">
    <label>Hasta</label>
    <input type="date" name="hasta" class="form-control" value="<?= htmlspecialchars($hasta) ?>">
  </div>

  <div class="col-md-2">
    <button class="btn btn-success w-100"><i class="bi bi-search"></i> Filtrar</button>
  </div>
</form>

<div class="col-md-2 mb-3 ">
  <a 
    href="<?= BASE_URL ?>reporte/pdf?filtro=<?= $filtro ?>&desde=<?= $desde ?>&hasta=<?= $hasta ?>"
    class="btn btn-warning w-100"
    target="_blank"
  >
    <i class="bi bi-file-earmark-pdf"></i> GENERAR PDF
  </a>
</div>

<div class="row mb-4">
  <!-- Total de Ventas -->
  <div class="col-md-4">
    <div class="card shadow-sm card-reporte total">
      <div class="card-body">
        <h6 class="card-title">Total de Ventas</h6>
        <h3 class="fw-bold text-primary">
          Bs <?= number_format(array_sum(array_column($ventas, 'total')), 2) ?>
        </h3>
      </div>
    </div>
  </div>

  <!-- Número de Operaciones -->
  <div class="col-md-4">
    <div class="card shadow-sm card-reporte operaciones">
      <div class="card-body">
        <h6 class="card-title">Número de Operaciones</h6>
        <h3 class="fw-bold text-success">
          <?= number_format(array_sum(array_column($ventas, 'cantidad'))) ?>
        </h3>
      </div>
    </div>
  </div>
</div>


<table class="table table-striped table-hover align-middle shadow-sm">
  <thead class="table-dark">
    <tr>
      <th>Fecha</th>
      <th class="text-center">Cantidad de Ventas</th>
      <th class="text-end">Total (Bs)</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach($ventas as $v): ?>
    <tr>
      <td><?= htmlspecialchars($v['fecha']) ?></td>
      <td class="text-center"><?= $v['cantidad'] ?></td>
      <td class="text-end"><?= number_format($v['total'], 2) ?></td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>
    </div>

<script>
document.getElementById('filtroSelect').addEventListener('change', e=>{
  const mostrar = e.target.value === 'rango';
  document.querySelectorAll('.rango-fechas').forEach(div=>{
    div.classList.toggle('d-none', !mostrar);
  });
});
</script>
