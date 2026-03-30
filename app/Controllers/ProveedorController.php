<?php
class ProveedorController extends BaseController {
    public function __construct(){
        if (empty($_SESSION['user_id'])) {
            $this->redirect('auth/login');
        }
    }

     // 📋 Listado + buscador
    public function index(){
        require_once __DIR__ . "/../Models/Proveedor.php";
        $model = new Proveedor();

        $q = $_GET['q'] ?? '';

        if(!empty($q)){
            $proveedores = $model->search($q);
        } else {
            $proveedores = $model->all();
        }

        $this->view('proveedor/index', [
            'proveedores' => $proveedores,
            'q' => $q
        ]);
    }
    //END BUSCADOR

    public function create(){
        $this->view('proveedor/form');
    }

    public function store(){
    require_once __DIR__ . "/../Models/Proveedor.php";

    $nombre   = trim($_POST['nombre'] ?? '');
    $contacto = trim($_POST['contacto'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');

        $errores = [];

// Nombre
if (!preg_match("/^[a-zA-ZáéíóúÁÉÍÓÚñÑ ]+$/", $nombre)) {
    $errores['nombre'] = "Solo letras y espacios.";
}

// Contacto
if (!preg_match("/^[a-zA-ZáéíóúÁÉÍÓÚñÑ ]+$/", $contacto)) {
    $errores['contacto'] = "Solo letras y espacios.";
}

// Teléfono
if (!preg_match("/^[67][0-9]{7}$/", $telefono)) {
    $errores['telefono'] = "Debe tener 8 dígitos y empezar con 6 o 7.";
}

// Si hay errores
if (!empty($errores)) {
    $_SESSION['errores'] = $errores;
    $_SESSION['old'] = $_POST;

    // Redirigir según sea editar o crear
    if (!empty($_POST['id_proveedor'])) {
        $this->redirect('proveedor/edit/' . $_POST['id_proveedor']);
    } else {
        $this->redirect('proveedor/create');
    }
    return;
}

    // ✅ Guardar si todo está bien
    $model = new Proveedor();
    $model->save($_POST);
    $this->redirect('proveedor/index');
}


    public function edit($id){
        require_once __DIR__ . "/../Models/Proveedor.php";
        $model = new Proveedor();
        $proveedor = $model->find($id);
        $this->view('proveedor/form', ['proveedor' => $proveedor]);
    }

    public function delete($id){
        require_once __DIR__ . "/../Models/Proveedor.php";
        $model = new Proveedor();
        $model->delete($id);
        $this->redirect('proveedor/index');
    }
}
