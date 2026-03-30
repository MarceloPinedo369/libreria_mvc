<h1 class="mb-4 text-warning fw-bold">Panel Principal</h1>

<style>
/* ================================
   EFECTO GENERAL DE LAS TARJETAS
================================ */
.card-hover {
  transition: transform 0.3s, box-shadow 0.3s;
  cursor: pointer;
  text-decoration: none;
  color: inherit;
  border-radius: 0.75rem;
}

.card-hover:hover {
  transform: translateY(-5px);
  box-shadow: 0 8px 20px rgba(0,0,0,0.25);
}

.card-hover .card-body {
  padding: 1.5rem;
}

/* Tamaño del icono */
.card-icon {
  font-size: 2.5rem;
}

/* ================================
   MODO OSCURO – SOLUCIÓN DE CONTRASTE
================================ */
.dark-mode .card {
  background-color: #1f1f1f; /* fondo visible */
  color: #f1f1f1;           /* texto claro */
}

.dark-mode .card h5 {
  color: #ffffff;
}

.dark-mode .card p {
  color: #FFD700; /* números en amarillo */
  font-weight: bold;
}

/* Iconos en amarillo en modo oscuro */
.dark-mode .card-icon {
  color: #FFD700 !important;
}

/*para tarjetas*/
/* ICONOS - TEMA CLARO */
body[data-theme="light"] .card-icon {
  color: #5dfd06;    /* Cambia al color que quieras */
  font-size: 3.0rem; /* Tamaño más grande en claro */
}

/* ICONOS - TEMA OSCURO */
body[data-theme="dark"] .card-icon {
  color: #FFD700;    /* Mantener amarillo */
  font-size: 3.0rem; /* Mismo tamaño o diferente si quieres */
}

/* ICONOS PANEL PRINCIPAL */
body[data-theme="light"] .card-icon {
  color: #3a5a40;
  font-size: 2.8rem;
}

body[data-theme="dark"] .card-icon {
  color: #FFD700;
  font-size: 2.8rem;
}

/* TARJETAS MÁS GRANDES */
.card-hover {
  padding: 2rem;
  min-height: 180px;
}

.card-hover h5 {
  font-size: 1.3rem;
  font-weight: 600;
}

.card-hover p.fs-4 {
  font-size: 2rem;
  font-weight: 700;
}

</style>

<div class="row g-4">

  <!-- ================= LIBROS ================= -->
  <!-- Muestra cantidad total de libros/productos -->
  <div class="col-md-3">
    <a href="<?= BASE_URL ?>producto/index" class="card card-hover border-0 shadow-sm h-100 text-center">
      <div class="card-body">
        <i class="bi bi-box-seam card-icon text-primary"></i>
        <h5 class="mt-2">Libros</h5>
        <p class="fs-4"><?= $counts['productos'] ?></p>
      </div>
    </a>
  </div>

  <!-- ================= CATEGORÍAS ================= -->
  <!-- Total de categorías registradas -->
  <div class="col-md-3">
    <a href="<?= BASE_URL ?>categoria/index" class="card card-hover border-0 shadow-sm h-100 text-center">
      <div class="card-body">
        <i class="bi bi-tags card-icon text-success"></i>
        <h5 class="mt-2">Categorías</h5>
        <p class="fs-4"><?= $counts['categorias'] ?></p>
      </div>
    </a>
  </div>

  <!-- ================= CLIENTES ================= -->
  <!-- Total de clientes del sistema -->
  <div class="col-md-3">
    <a href="<?= BASE_URL ?>cliente/index" class="card card-hover border-0 shadow-sm h-100 text-center">
      <div class="card-body">
        <i class="bi bi-people card-icon text-warning"></i>
        <h5 class="mt-2">Clientes</h5>
        <p class="fs-4"><?= $counts['clientes'] ?></p>
      </div>
    </a>
  </div>

  <!-- ================= VENTAS ================= -->
  <!-- Total de ventas realizadas -->
  <div class="col-md-3">
    <a href="<?= BASE_URL ?>venta/index" class="card card-hover border-0 shadow-sm h-100 text-center">
      <div class="card-body">
        <i class="bi bi-cart-check card-icon text-danger"></i>
        <h5 class="mt-2">Ventas</h5>
        <p class="fs-4"><?= $counts['ventas'] ?></p>
      </div>
    </a>
  </div>

  <!-- ================= USUARIOS ================= -->
  <!-- Usuarios registrados en el sistema -->
  <div class="col-md-3">
    <a href="<?= BASE_URL ?>usuario/index" class="card card-hover border-0 shadow-sm h-100 text-center">
      <div class="card-body">
        <i class="bi bi-person-gear card-icon text-info"></i>
        <h5 class="mt-2">Usuarios</h5>
        <p class="fs-4"><?= $counts['usuarios'] ?></p>
      </div>
    </a>
  </div>

  <!-- ================= PROVEEDORES ================= -->
  <!-- Proveedores activos -->
  <div class="col-md-3">
    <a href="<?= BASE_URL ?>proveedor/index" class="card card-hover border-0 shadow-sm h-100 text-center">
      <div class="card-body">
        <i class="bi bi-truck card-icon text-secondary"></i>
        <h5 class="mt-2">Proveedores</h5>
        <p class="fs-4"><?= $counts['proveedores'] ?></p>
      </div>
    </a>
  </div>

  <!-- ================= INGRESOS ================= -->
  <!-- Ingresos de inventario -->
  <div class="col-md-3">
    <a href="<?= BASE_URL ?>ingresoinventario/index" class="card card-hover border-0 shadow-sm h-100 text-center">
      <div class="card-body">
        <i class="bi bi-box-arrow-in-down card-icon text-primary"></i>
        <h5 class="mt-2">Ingresos</h5>
        <p class="fs-4"><?= $counts['ingresos'] ?></p>
      </div>
    </a>
  </div>

  <!-- ================= MOVIMIENTOS ================= -->
  <!-- Historial de movimientos de stock -->
  <div class="col-md-3">
    <a href="<?= BASE_URL ?>historialstock/index" class="card card-hover border-0 shadow-sm h-100 text-center">
      <div class="card-body">
        <i class="bi bi-arrow-left-right card-icon text-success"></i>
        <h5 class="mt-2">Movimientos</h5>
        <p class="fs-4"><?= $counts['movimientos'] ?></p>
      </div>
    </a>
  </div>

</div>
