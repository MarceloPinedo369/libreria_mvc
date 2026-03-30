<?php

class IngresoInventarioController extends BaseController {

    public function __construct(){
        if(empty($_SESSION['user_id'])){
            $this->redirect('auth/login');
        }
    }

    public function index(){
        require_once __DIR__ . '/../Models/IngresoInventario.php';
        $model = new IngresoInventario();
        $ingresos = $model->all();
        $this->view('ingreso/index', ['ingresos' => $ingresos]);
    }

    public function create(){
        $this->view('ingreso/form');
    }

    public function store(){
        require_once __DIR__ . '/../Models/IngresoInventario.php';
        $model = new IngresoInventario();
        $model->save($_POST);
        $this->redirect('ingresoinventario/index');
    }

    public function edit($id){
        require_once __DIR__ . '/../Models/IngresoInventario.php';

        $model = new IngresoInventario();
        $ingreso = $model->find($id);

        $this->view('ingreso/form', [
            'ingreso' => $ingreso
        ]);
    }

    /* ===============================
       🔎 AUTOCOMPLETE AJAX
       =============================== */

    public function buscarProducto(){
        require_once __DIR__ . '/../Models/Producto.php';
        $model = new Producto();

        $q = $_GET['q'] ?? '';

        echo json_encode($model->buscarPorNombre($q));
    }

    public function buscarProveedor(){
        require_once __DIR__ . '/../Models/Proveedor.php';
        $model = new Proveedor();

        $q = $_GET['q'] ?? '';

        echo json_encode($model->buscarPorNombre($q));
    }

    public function delete($id){
        require_once __DIR__ . '/../Models/IngresoInventario.php';
        $model = new IngresoInventario();
        $model->delete($id);
        $this->redirect('ingresoinventario/index');
    }
}
