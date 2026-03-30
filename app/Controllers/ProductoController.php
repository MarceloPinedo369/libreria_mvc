<?php
class ProductoController extends BaseController {

    public function __construct(){
        if(empty($_SESSION['user_id'])){
            $this->redirect('auth/login');
        }
    }

    // Listado + buscador
    public function index(){
    require_once __DIR__ . "/../Models/Producto.php";
    $model = new Producto();

    $q = $_GET['q'] ?? '';
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $limit = 10;

    if($page < 1) $page = 1;

    $total = $model->countAll($q);
    $totalPages = ceil($total / $limit);

    if($page > $totalPages && $totalPages > 0){
        $page = $totalPages;
    }

    $offset = ($page - 1) * $limit;

    $productos = $model->paginate($limit, $offset, $q);

    // 👇 NUEVO: calcular rango mostrado
    $start = $total > 0 ? $offset + 1 : 0;
    $end = min($offset + $limit, $total);

    $this->view('producto/index', [
        'productos' => $productos,
        'q' => $q,
        'page' => $page,
        'totalPages' => $totalPages,
        'total' => $total,
        'start' => $start,
        'end' => $end
    ]);
}
    // Mostrar formulario de creación
    public function create(){
        require_once __DIR__ . "/../Models/Categoria.php";
        require_once __DIR__ . "/../Models/Autor.php";

        $this->view('producto/form', [
            'categorias' => (new Categoria())->all()
            // ❌ ya NO enviamos todos los autores
        ]);
    }

    // Guardar producto (AUTOR INTELIGENTE)
public function store(){

    require_once __DIR__ . "/../Models/Producto.php";
    require_once __DIR__ . "/../Models/Autor.php";

    $autorModel = new Autor();

    try {

        // ===== VALIDACIÓN AUTOR =====
        $idAutor = null;
        $nombreCompleto = trim($_POST['autor_nombre'] ?? '');

        if (!empty($_POST['id_autor'])) {

            $idAutor = $_POST['id_autor'];

        } else {

            if ($nombreCompleto === '') {

                $_SESSION['error_autor'] = "Debe ingresar un autor";
                $_SESSION['old'] = $_POST;
                $this->redirect('producto/create');
                return;
            }

            $partes = preg_split('/\s+/', $nombreCompleto);

            $nombre = $partes[0] ?? '';
            $apellidoPaterno = $partes[1] ?? '';
            $apellidoMaterno = $partes[2] ?? '';

            $autorExistente = $autorModel->buscarExacto(
                $nombre,
                $apellidoPaterno,
                $apellidoMaterno
            );

            if ($autorExistente) {

                $idAutor = $autorExistente['id_autor'];

            } else {

                $idAutor = $autorModel->crear([
                    'nombre_autor' => $nombre,
                    'apellido_paterno' => $apellidoPaterno,
                    'apellido_materno' => $apellidoMaterno
                ]);
            }
        }

        $_POST['id_autor'] = $idAutor;

        // 🔥 AQUÍ ESTÁ LO IMPORTANTE
        (new Producto())->save($_POST);

        unset($_SESSION['old']);
        $this->redirect('producto/index');

    } catch (Exception $e) {

        // 💥 CAPTURA EL ERROR
        $_SESSION['error'] = $e->getMessage();
        $_SESSION['old'] = $_POST;

        $this->redirect('producto/create');
    }
}

    // Editar producto
    public function edit($id){
        require_once __DIR__ . "/../Models/Producto.php";
        require_once __DIR__ . "/../Models/Categoria.php";

        $this->view('producto/form', [
            'producto' => (new Producto())->find($id),
            'categorias' => (new Categoria())->all()
        ]);
    }

    // Eliminar producto
    public function delete($id){
        require_once __DIR__ . "/../Models/Producto.php";
        (new Producto())->delete($id);
        $this->redirect('producto/index');
    }
}
