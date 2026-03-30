<?php
class AuthController extends BaseController {
    public function login(){
        $this->view('auth/login', [], 'auth'); // 👈 importante
    }

    public function doLogin(){
        require_once __DIR__ . "/../Models/Usuario.php";
        $userModel = new Usuario();

        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        $user = $userModel->findByEmail($email);

        if ($user && password_verify($password, $user['contrasena'])) {
            $_SESSION['user'] = $user['nombre'];
            $_SESSION['user_id'] = $user['id_usuario'];
            // 🔥 ESTA LÍNEA ACTIVA EL SPLASH (SOLO AL INGRESAR)
            $_SESSION['show_splash'] = true;

            $this->redirect('dashboard/index');
        } else {
            $error = "Credenciales incorrectas";
            $this->view('auth/login', ['error' => $error], 'auth');
        }


    }

    public function logout(){
        session_destroy();
        $this->redirect('auth/login');
    }
//para cambiar usuario
    public function perfil() {
    $this->view('auth/perfil');
}
public function actualizarPerfil() {
    require_once __DIR__ . '/../Models/Usuario.php';
    $usuario = new Usuario();

    $id = $_SESSION['user_id'];

    if (!empty($_POST['username'])) {
        $usuario->actualizarUsername($id, $_POST['username']);
    }

    if (!empty($_POST['password'])) {
        $usuario->actualizarPassword($id, $_POST['password']);
    }

    $this->redirect('auth/perfil');
}
//end para cambiar usuario
}
