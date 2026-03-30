<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Reporte de Ventas</title>

<style>
body {
  font-family: Arial, sans-serif;
  font-size: 12px;
  margin: 20px;
  color: #333;
  background: #ffffff;
}

/* ===== HEADER COMPACTO ===== */
.header-lib {
  width: 100%;
  border-bottom: 2px solid #1a237e;
  padding-bottom: 8px;
  margin-bottom: 15px;
}

.header-table {
  width: 100%;
  border-collapse: collapse;
}

.header-table td {
  vertical-align: middle;
}

.logo {
  width: 60px;
}

.logo img {
  width: 60px;
}

.header-text {
  text-align: left;
  padding-left: 12px;
}

.header-text h1 {
  margin: 0;
  font-size: 15px;
  color: #1a237e;
}

.header-text p {
  margin: 2px 0 0;
  font-size: 11px;
  color: #555;
}

/* ===== TITULO ===== */
.titulo {
  text-align: center;
  margin: 15px 0;
}

.titulo h2 {
  margin: 0;
  font-size: 16px;
  color: #1a237e;
  border-bottom: 1px solid #1a237e;
  display: inline-block;
  padding-bottom: 4px;
}

/* ===== RESUMEN ===== */
.resumen {
  border-left: 4px solid #1a237e;
  padding: 8px 12px;
  margin-bottom: 15px;
  font-size: 12px;
}

.resumen strong {
  color: #1a237e;
}

/* ===== TABLA ===== */
table {
  width: 100%;
  border-collapse: collapse;
  font-size: 12px;
}

th {
  background: #1a237e;
  color: #ffffff;
  padding: 6px;
  text-align: center;
}

td {
  padding: 6px;
  border-bottom: 1px solid #ccc;
  text-align: right;
}

td:first-child {
  text-align: left;
}

tr:nth-child(even) {
  background: #f1f3ff;
}

/* ===== FOOTER ===== */
.footer {
  margin-top: 15px;
  font-size: 10px;
  text-align: right;
  color: #666;
}
</style>
</head>

<body>

<!-- ===== HEADER ===== -->
<table class="header-table" width="100%">
  <tr>
    <td width="80">
      <?php
$imgPath = dirname(__DIR__, 3) . '/public/assets/img/umsa.jpg';
$imgData = base64_encode(file_get_contents($imgPath));
?>
<img src="data:image/jpeg;base64,<?= $imgData ?>" width="60">
    </td>
    <td>
      <h1 style="margin:0;font-size:16px;">Librería Facultativa del Bicentenario</h1>
      <p style="margin:4px 0 0;font-size:11px;">Universidad Mayor de San Andrés</p>
    </td>
  </tr>
</table>

<!-- ===== TITULO ===== -->
<div class="titulo">
  <h2>REPORTE DE VENTAS</h2>
</div>

<!-- ===== RESUMEN ===== -->
<div class="resumen">
  <div><strong>Filtro:</strong> <?= strtoupper($filtro) ?></div>
  <?php if($filtro === 'rango'): ?>
    <div><strong>Periodo:</strong> <?= $desde ?> al <?= $hasta ?></div>
  <?php endif; ?>
  <div><strong>Total Ventas:</strong> Bs <?= number_format(array_sum(array_column($ventas,'total')),2) ?></div>
  <div><strong>N° Operaciones:</strong> <?= array_sum(array_column($ventas,'cantidad')) ?></div>
</div>

<!-- ===== TABLA ===== -->
<table>
<thead>
<tr>
  <th>Fecha</th>
  <th>Cantidad</th>
  <th>Total (Bs)</th>
</tr>
</thead>
<tbody>
<?php foreach($ventas as $v): ?>
<tr>
  <td><?= $v['fecha'] ?></td>
  <td><?= $v['cantidad'] ?></td>
  <td><?= number_format($v['total'],2) ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>

<div class="footer">
  Reporte generado el <?= date('d/m/Y H:i') ?>
</div>
</body>
</html>

