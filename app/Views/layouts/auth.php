<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">

<title>Login - Librería Bicentenario</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>assets/css/styles.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>

body{
    height:100vh;
    background: linear-gradient(135deg,#0f4c81,#c2185b);
    display:flex;
    justify-content:center;
    align-items:center;
    font-family:'Segoe UI',sans-serif;
}

/* TARJETA LOGIN */

.login-card{
    width:100%;
    max-width:520px;
    padding:40px;
    border-radius:18px;

    background:rgba(255,255,255,0.95);

    box-shadow:
        0 10px 35px rgba(0,0,0,.25);

    backdrop-filter:blur(6px);

    animation:fadeUp .7s ease;
}

/* HEADER */

.login-header{
    text-align:center;
    margin-bottom:25px;
}

.login-header img{
    width:65px;
    margin-bottom:10px;
}

.login-header h3{
    font-weight:700;
    color:#333;
}

.login-header p{
    color:#666;
    font-size:14px;
}

/* INPUTS */

.form-control{
    border-radius:10px;
    padding:12px;
    font-size:15px;
}

.input-group-text{
    border-radius:10px 0 0 10px;
}

/* BOTON */

.btn-login{
    background:linear-gradient(135deg,#ff6a00,#ee0979);
    border:none;
    border-radius:10px;
    font-weight:600;
    padding:12px;
    color:white;
    transition:all .3s;
}

.btn-login:hover{
    transform:translateY(-2px);
    box-shadow:0 6px 18px rgba(0,0,0,.25);
}

/* LINK */

.forgot{
    font-size:13px;
    color:#777;
    text-decoration:none;
}

.forgot:hover{
    color:#c2185b;
}

/* FOOTER */

.footer-login{
    text-align:center;
    font-size:13px;
    margin-top:15px;
    color:#777;
}

/* ANIMACION */

@keyframes fadeUp{
from{
opacity:0;
transform:translateY(30px);
}
to{
opacity:1;
transform:translateY(0);
}
}

</style>
</head>

<body>

<div class="login-card">

<div class="login-header">

<img src="<?= BASE_URL ?>assets/img/umsa.jpg">

<h3>Librería Bicentenario</h3>

<p>Inicia sesión para continuar</p>

</div>


<?php if(!empty($error)): ?>
<div class="alert alert-danger text-center">
<?= $error ?>
</div>
<?php endif; ?>


<form action="<?= BASE_URL ?>auth/doLogin" method="post">

<div class="mb-3">

<label class="form-label fw-semibold">Correo electrónico</label>

<div class="input-group">

<span class="input-group-text bg-light">
<i class="bi bi-envelope-fill"></i>
</span>

<input type="email"
name="email"
class="form-control"
placeholder="ejemplo@correo.com"
required>

</div>

</div>


<div class="mb-3">

<label class="form-label fw-semibold">Contraseña</label>

<div class="input-group">

<span class="input-group-text bg-light">
<i class="bi bi-lock-fill"></i>
</span>

<input type="password"
name="password"
id="password"
class="form-control"
placeholder="********"
required>

<button type="button"
class="btn btn-outline-secondary"
onclick="togglePassword()">

<i class="bi bi-eye-fill"
id="toggleIcon"></i>

</button>

</div>

</div>


<div class="d-grid mt-3">

<button type="submit" class="btn btn-login">
Ingresar
</button>

</div>


<div class="text-center mt-3">

<a href="#" class="forgot">
Si olvidaste tu contraseña, 
comunícate con el administrador 
del sistema para restablecerla
</a>

</div>

</form>


<div class="fw-bold footer-login">

© <?= date("Y") ?> Librería Bicentenario

</div>

</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>

function togglePassword(){

const input=document.getElementById("password");
const icon=document.getElementById("toggleIcon");

if(input.type==="password"){
input.type="text";
icon.classList.remove("bi-eye-fill");
icon.classList.add("bi-eye-slash-fill");
}else{
input.type="password";
icon.classList.remove("bi-eye-slash-fill");
icon.classList.add("bi-eye-fill");
}

}

</script>

</body>
</html>