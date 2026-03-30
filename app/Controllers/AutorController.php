<?php
class AutorController extends BaseController {

    public function __construct() {
        if (empty($_SESSION['user_id'])) {
            $this->redirect('auth/login');
        }
    }

        // Listado + buscador
    public function index(){
        require_once __DIR__ . "/../Models/Autor.php";
        $model = new Autor();

        $q = $_GET['q'] ?? '';

        if(!empty($q)){
            $autores = $model->search($q);
        } else {
            $autores = $model->all();
        }

        $this->view('autor/index', [
            'autores' => $autores,
            'q' => $q
        ]);
    }

    public function create() {
        $this->view('autor/form');
    }

    public function edit($id) {
        require_once __DIR__ . '/../Models/Autor.php';
        $model = new Autor();
        $autor = $model->find($id);
        $this->view('autor/form', ['autor' => $autor]);
    }

    public function store() {
    require_once __DIR__ . '/../Models/Autor.php';
    $model = new Autor();

    try {

        // 🔥 NORMALIZAR DATOS
        $nombre = strtoupper(trim($_POST['nombre_autor'] ?? ''));
        $apPaterno = strtoupper(trim($_POST['apellido_paterno'] ?? ''));
        $apMaterno = strtoupper(trim($_POST['apellido_materno'] ?? ''));

        // 🔥 VALIDAR EXISTENCIA
        $existe = $model->buscarExacto($nombre, $apPaterno, $apMaterno);

        if ($existe) {
            throw new Exception("El autor ya existe");
        }

        // 🔥 REEMPLAZAR DATOS NORMALIZADOS
        $_POST['nombre_autor'] = $nombre;
        $_POST['apellido_paterno'] = $apPaterno;
        $_POST['apellido_materno'] = $apMaterno;

        $model->save($_POST);

        $this->redirect('autor/index');

    } catch (Exception $e) {

        $_SESSION['error'] = $e->getMessage();
        $_SESSION['old'] = $_POST;

        $this->redirect('autor/create');
    }
}

    public function delete($id) {
        require_once __DIR__ . '/../Models/Autor.php';
        $model = new Autor();
        $model->delete($id);
        $this->redirect('autor/index');
    }

    
    public function buscar()
{
    // Evitar errores de cabecera
    header('Content-Type: application/json; charset=utf-8');

    $q = $_GET['q'] ?? '';
    $q = trim($q);

    if (strlen($q) < 2) {
        echo json_encode([]);
        return;
    }

    $autorModel = new Autor();
    $autores = $autorModel->buscarPorNombre($q);

    echo json_encode($autores);
}

}


