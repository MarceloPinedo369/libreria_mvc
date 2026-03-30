<?php
class UsuarioController extends BaseController {
    public function __construct(){
        if(empty($_SESSION['user_id'])){
            $this->redirect('auth/login');
        }
    }

    public function index(){
        require_once __DIR__ . "/../Models/Usuario.php";
        $model = new Usuario();
        $usuarios = $model->all();
        $this->view('usuario/index', ['usuarios'=>$usuarios]);
    }

    public function create(){
        $this->view('usuario/form');
    }

    public function store() {
    require_once __DIR__ . '/../Models/Usuario.php';

    $usuario = new Usuario();

    try {

        $usuario->crear([
            'nombre'    => $_POST['nombre'],
            'apellido'  => $_POST['apellido'],
            'email'     => $_POST['email'],
            'password'  => $_POST['contrasena'],
            'rol'       => $_POST['rol']
        ]);

        $_SESSION['success'] = "Usuario registrado correctamente";
        $this->redirect('usuario/index');

    } catch (Exception $e) {

        $_SESSION['error'] = $e->getMessage();
        $_SESSION['old'] = $_POST;

        $this->redirect('usuario/create');
    }
}

    public function edit($id){
        require_once __DIR__ . "/../Models/Usuario.php";
        $model = new Usuario();
        $usuario = $model->find($id);
        $this->view('usuario/form', ['usuario'=>$usuario]);
    }

public function delete($id) {
    $model = new Usuario();

    try {
        $model->delete($id);
        $_SESSION['success'] = 'Usuario eliminado correctamente';
    } catch (Exception $e) {
        $_SESSION['error'] = $e->getMessage();
    }

    $this->redirect('usuario');
}

public function update($id){
    require_once __DIR__ . "/../Models/Usuario.php";
    $model = new Usuario();

    $_POST['id_usuario'] = $id;

    try {
        $model->save($_POST);
        $_SESSION['success'] = 'Usuario actualizado correctamente';
        $this->redirect('usuario/index');
    } catch (Exception $e) {
        $_SESSION['error'] = $e->getMessage();
        $this->redirect('usuario/edit/'.$id);
    }
}

public function perfil($id){
    require_once __DIR__ . '/../Models/Usuario.php';

    $model = new Usuario();
    $usuario = $model->find($id); // usar el id que viene por parámetro

    $this->view('usuario/perfil', ['usuario' => $usuario]);
}

}
