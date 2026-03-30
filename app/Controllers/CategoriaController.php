<?php
class CategoriaController extends BaseController {
    public function __construct(){
        if(empty($_SESSION['user_id'])){
            $this->redirect('auth/login');
        }
    }


      // Listado + buscador
    public function index(){
        require_once __DIR__ . "/../Models/Categoria.php";
        $model = new Categoria();

        $q = $_GET['q'] ?? '';

        if(!empty($q)){
            $categorias = $model->search($q);
        } else {
            $categorias = $model->all();
        }

        $this->view('categoria/index', [
            'categorias' => $categorias,
            'q' => $q
        ]);
    }

    public function create(){
        $this->view('categoria/form');
    }

    public function store(){
    require_once __DIR__ . "/../Models/Categoria.php";
    $model = new Categoria();

    try {

        // 🔥 NORMALIZAR
        $nombre = strtoupper(trim($_POST['nombre_categoria'] ?? ''));

        // 🔥 VALIDAR DUPLICADO
        $existe = $model->buscarPorNombreExacto($nombre, $_POST['id_categoria'] ?? null);

        if ($existe) {
            throw new Exception("La categoría ya existe");
        }

        $_POST['nombre_categoria'] = $nombre;

        $model->save($_POST);

        $this->redirect('categoria/index');

    } catch (Exception $e) {

        $_SESSION['error'] = $e->getMessage();
        $_SESSION['old'] = $_POST;

        $this->redirect('categoria/create');
    }
}

    public function edit($id){
        require_once __DIR__ . "/../Models/Categoria.php";
        $model = new Categoria();
        $categoria = $model->find($id);
        $this->view('categoria/form', ['categoria'=>$categoria]);
    }

    public function delete($id){
        require_once __DIR__ . "/../Models/Categoria.php";
        $model = new Categoria();
        $model->delete($id);
        $this->redirect('categoria/index');
    }
}
