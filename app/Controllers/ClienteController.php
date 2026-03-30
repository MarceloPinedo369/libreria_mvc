<?php
class ClienteController extends BaseController {
    public function __construct(){
        if(empty($_SESSION['user_id'])){
            $this->redirect('auth/login');
        }
    }

       // Listado + buscador
    public function index(){
        require_once __DIR__ . "/../Models/Cliente.php";
        $model = new Cliente();

        $q = $_GET['q'] ?? '';

        if(!empty($q)){
            $clientes = $model->search($q);
        } else {
            $clientes = $model->all();
        }

        $this->view('cliente/index', [
            'clientes' => $clientes,
            'q' => $q
        ]);
    }
    public function create(){
        $this->view('cliente/form');
    }

    public function store(){
    require_once __DIR__ . "/../Models/Cliente.php";
    $model = new Cliente();

    try {

        // 🔥 NORMALIZAR
        $ci = trim($_POST['ci'] ?? '');

        // 🔥 VALIDAR DUPLICADO
        $existe = $model->buscarPorCiExacto($ci, $_POST['id_cliente'] ?? null);

        if ($existe) {
            throw new Exception("El cliente con ese CI ya existe");
        }

        $_POST['ci'] = $ci;

        $model->save($_POST);

        $this->redirect('cliente/index');

    } catch (Exception $e) {

        $_SESSION['error'] = $e->getMessage();
        $_SESSION['old'] = $_POST;

        $this->redirect('cliente/create');
    }
}

    public function edit($id){
        require_once __DIR__ . "/../Models/Cliente.php";
        $model = new Cliente();
        $cliente = $model->find($id);
        $this->view('cliente/form', ['cliente'=>$cliente]);
    }

    public function delete($id){
        require_once __DIR__ . "/../Models/Cliente.php";
        $model = new Cliente();
        $model->delete($id);
        $this->redirect('cliente/index');
    }
}
