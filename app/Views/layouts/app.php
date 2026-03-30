<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Panel - Librería Bicentenario</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">


<style>
/* ===============================
   VARIABLES
================================ */
:root {
  --bg-sidebar: linear-gradient(180deg,#2c3e50,#34495e);
  --text-sidebar: #e0e0e0;
  --text-sidebar-active: #f4a261;

  --navbar-bg: #f9f9f9;
  --body-bg: #f5f6fa;
  --surface-bg: #ffffff;
  --surface-border: #dee2e6;
  --text-main: #212529;

  --accent: #3a5a40;
}

[data-theme="dark"] {
  --bg-sidebar: linear-gradient(180deg,#1a1f24,#222831);
  --text-sidebar: #d1d5db;
  --text-sidebar-active: #ffd369;

  --navbar-bg: #1e1e1e;
  --body-bg: #121212;
  --surface-bg: #1f2933;
  --surface-border: #374151;
  --text-main: #e5e7eb;
}

/* ===============================
   GLOBAL
================================ */
body {
  background: var(--body-bg);
  color: var(--text-main);
  font-family: 'Poppins','Segoe UI',sans-serif;
  transition: background .3s,color .3s;
}

/* ===============================
   SIDEBAR
================================ */
#sidebar-wrapper {
  width: 250px;
  min-height: 100vh;
  background: var(--bg-sidebar);
  position: fixed;
  top: 0;
  left: 0;
  z-index: 1050;
  transition: transform .3s ease;
}

#sidebar-wrapper.collapsed {
  transform: translateX(-100%);
}

.sidebar-heading {
  padding: 1.3rem;
  text-align: center;
  font-weight: 600;
  color: var(--text-sidebar-active);
  border-bottom: 1px solid rgba(255,255,255,.1);
}

.list-group-item {
  background: transparent;
  border: none;
  color: var(--text-sidebar);
  display: flex;
  align-items: center;
  gap: .8rem;
  padding: .85rem 1.4rem;
  transition: all .2s;
}

.list-group-item i {
  font-size: 1.4rem;
  color: var(--text-sidebar-active);
}

.list-group-item:hover {
  background: rgba(255,255,255,.06);
  transform: translateX(4px);
}

.list-group-item.active {
  border-left: 4px solid var(--text-sidebar-active);
  font-weight: 600;
}

/* ===============================
   CONTENT
================================ */
#page-content-wrapper {
  margin-left: 250px;
  min-height: 100vh;
  transition: margin-left .3s ease;
}

#sidebar-wrapper.collapsed + #page-content-wrapper {
  margin-left: 0;
}

/* ===============================
   NAVBAR
================================ */
.navbar {
  background: var(--navbar-bg);
  border-bottom: 1px solid var(--surface-border);
}

#sidebarToggle {
  background: var(--accent);
  color: #fff;
}

/* ===============================
   CONTENIDO
================================ */
.container-fluid,
.card,
.modal-content {
  background: var(--surface-bg);
  color: var(--text-main);
  border-color: var(--surface-border);
}

/* ===============================
   AUTOCOMPLETE AUTOR
================================ */

.autocomplete-list {
  z-index: 2000;
  max-height: 220px;
  overflow-y: auto;
  border-radius: 8px;
  margin-top: 4px;
  padding: 0;
  list-style: none;
  border: 1px solid var(--surface-border);
  background: var(--surface-bg);
  box-shadow: 0 8px 20px rgba(0,0,0,.15);
}

.autocomplete-item {
  padding: 10px 14px;
  cursor: pointer;
  transition: background .2s ease, color .2s ease;
}

.autocomplete-item:hover {
  background: var(--accent);
  color: #fff;
}

/* Scroll bonito */
.autocomplete-list::-webkit-scrollbar {
  width: 6px;
}

.autocomplete-list::-webkit-scrollbar-thumb {
  background: rgba(0,0,0,.2);
  border-radius: 3px;
}

/* En dark ya funciona automático porque usas variables */

/* ===============================
   RESPONSIVE
================================ */
@media (max-width: 992px) {
  #sidebar-wrapper {
    transform: translateX(-100%);
  }
  #sidebar-wrapper.show {
    transform: translateX(0);
  }
  #page-content-wrapper {
    margin-left: 0;
  }
}
</style>
</head>

<body data-theme="light">

<?php if (!empty($_SESSION['show_splash'])): ?>
<style>
/* === SPLASH SCREEN === */
#splash-screen {
  position: fixed;
  inset: 0;
  z-index: 9999;
  display: flex;
  justify-content: center;
  align-items: center;
  background: linear-gradient(
    135deg,
    rgba(180, 0, 0, 0.92),
    rgba(10, 25, 70, 0.92)
  );
}

.splash-box {
  text-align: center;
  color: #fff;
  animation: fadeIn 1s ease-in-out;
}

.splash-logo {
  width: 130px;
  margin-bottom: 20px;
}

.splash-title {
  font-size: 52px;
  margin: 0;
  font-weight: 800;
  letter-spacing: 2px;
  text-transform: uppercase;
  background: linear-gradient(90deg, #ffd166, #ffd166);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  text-shadow: 0 0 25px rgba(255, 209, 102, 0.35);
}

.splash-subtitle {
  font-size: 20px;
  margin-top: 10px;
  letter-spacing: 3px;
  text-transform: uppercase;
  color: rgba(255, 255, 255, 0.75);
}
@keyframes fadeIn {
  from { opacity: 0; transform: scale(0.95); }
  to   { opacity: 1; transform: scale(1); }
}
</style>
</head>

<body>

<!-- ================= SPLASH ================= -->
<div id="splash-screen">
  <div class="splash-box">
    <img src="<?= BASE_URL ?>assets/img/umsa.png">
    <h1 class="splash-title">Bienvenido</h1>
    <p class="splash-subtitle">Librería Bicentenario</p>
  </div>
</div>
<!-- ========================================= -->

<!-- ============== DASHBOARD ================ -->
<div id="dashboard" style="display:none">
  <h2>Dashboard cargado</h2>
</div>
<!-- ========================================= -->

<script>
window.addEventListener("load", () => {
  setTimeout(() => {
    document.getElementById("splash-screen").style.display = "none";
    document.getElementById("dashboard").style.display = "block";
  }, 2000);
});
</script>
<script>
  // ESTE SCRIPT SE EJECUTA AL INSTANTE
  document.body.style.overflow = "hidden";

  setTimeout(function () {
    var splash = document.getElementById("splash-screen");
    if (splash) splash.remove();
    document.body.style.overflow = "auto";
  }, 2000);
</script>
<?php unset($_SESSION['show_splash']); endif; ?>

<div class="d-flex">

<!-- SIDEBAR -->
<div id="sidebar-wrapper">
  <div class="sidebar-heading">📚 Librería</div>
  <div class="list-group list-group-flush">

    <a href="<?= BASE_URL ?>dashboard/index" class="list-group-item <?= strpos($_SERVER['REQUEST_URI'],'dashboard')?'active':'' ?>">
      <i class="bi bi-speedometer2"></i> Panel Principal
    </a>

    <a href="<?= BASE_URL ?>categoria/index" class="list-group-item <?= strpos($_SERVER['REQUEST_URI'],'categoria')?'active':'' ?>">
      <i class="bi bi-tags"></i> Categorías
    </a>

    <a href="<?= BASE_URL ?>autor/index" class="list-group-item <?= strpos($_SERVER['REQUEST_URI'],'autor')?'active':'' ?>">
      <i class="bi bi-person-vcard"></i> Autores
    </a>

    <a href="<?= BASE_URL ?>producto/index" class="list-group-item <?= strpos($_SERVER['REQUEST_URI'],'producto')?'active':'' ?>">
      <i class="bi bi-box-seam"></i> Libros
    </a>

    <a href="<?= BASE_URL ?>cliente/index" class="list-group-item <?= strpos($_SERVER['REQUEST_URI'],'cliente')?'active':'' ?>">
      <i class="bi bi-people"></i> Clientes
    </a>

    <a href="<?= BASE_URL ?>venta/index" class="list-group-item <?= strpos($_SERVER['REQUEST_URI'],'venta')?'active':'' ?>">
      <i class="bi bi-cart-check"></i> Ventas
    </a>

    <a href="<?= BASE_URL ?>usuario/index" class="list-group-item <?= strpos($_SERVER['REQUEST_URI'],'usuario')?'active':'' ?>">
      <i class="bi bi-person-gear"></i> Usuarios
    </a>

    <a href="<?= BASE_URL ?>proveedor/index" class="list-group-item <?= strpos($_SERVER['REQUEST_URI'],'proveedor')?'active':'' ?>">
      <i class="bi bi-truck"></i> Proveedores
    </a>

    <a href="<?= BASE_URL ?>ingresoinventario/index" class="list-group-item <?= strpos($_SERVER['REQUEST_URI'],'ingresoinventario')?'active':'' ?>">
      <i class="bi bi-box-arrow-in-down"></i> Ingresos
    </a>

    <a href="<?= BASE_URL ?>reporte/index" class="list-group-item <?= strpos($_SERVER['REQUEST_URI'],'reporte')?'active':'' ?>">
      <i class="bi bi-bar-chart-line"></i> Reportes
    </a>

  </div>
</div>

<!-- CONTENT -->
<div id="page-content-wrapper" class="w-100">

<nav class="navbar px-3">
  <button id="sidebarToggle" class="btn btn-sm">
    <i class="bi bi-list"></i>
  </button>

  <div class="ms-auto d-flex align-items-center gap-3">
    <input type="checkbox" id="themeToggle">
    <span><?= $_SESSION['user'] ?? 'Invitado'; ?></span>
    <a href="<?= BASE_URL ?>auth/logout" class="btn btn-outline-danger btn-sm">
      <i class="bi bi-box-arrow-right"></i>
    </a>
  </div>
</nav>

<div class="container-fluid p-4">
  <?php require $viewFile; ?>
</div>

</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
const sidebar = document.getElementById('sidebar-wrapper');
const toggleBtn = document.getElementById('sidebarToggle');

toggleBtn.onclick = () => {
  sidebar.classList.toggle('collapsed');
  sidebar.classList.toggle('show');
};

// cerrar sidebar tocando fuera (móvil)
document.addEventListener('click', e => {
  if (window.innerWidth <= 992 &&
      !sidebar.contains(e.target) &&
      !toggleBtn.contains(e.target)) {
    sidebar.classList.remove('show');
  }
});

// tema
const body = document.body;
const themeToggle = document.getElementById('themeToggle');
const savedTheme = localStorage.getItem('theme');

if (savedTheme) body.dataset.theme = savedTheme;
themeToggle.checked = savedTheme === 'dark';

themeToggle.onchange = () => {
  const theme = themeToggle.checked ? 'dark' : 'light';
  body.dataset.theme = theme;
  localStorage.setItem('theme', theme);
};
</script>

</body>
</html>
</body>
</html>
