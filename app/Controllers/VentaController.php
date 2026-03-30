<?php
class VentaController extends BaseController {

    public function __construct(){
        if(empty($_SESSION['user_id'])){
            $this->redirect('auth/login');
        }
    }

    // 📋 Listado + buscador
    public function index(){
        require_once __DIR__ . "/../Models/Venta.php";
        $model = new Venta();

        $q = $_GET['q'] ?? '';

        $ventas = !empty($q) ? $model->search($q) : $model->all();

        $this->view('venta/index', [
            'ventas' => $ventas,
            'q' => $q
        ]);
    }

    // 📝 Formulario de venta (YA NO carga miles de registros)
    public function create(){
        $this->view('venta/form');
    }

    // 💾 Guardar venta
    public function store(){
    require_once __DIR__ . "/../Models/Venta.php";
    require_once __DIR__ . "/../Models/Cliente.php";

    // ===== VALIDAR CLIENTE =====
    $id_cliente = $_POST['id_cliente'] ?? null;

    if (empty($id_cliente) || !is_numeric($id_cliente)) {
        $_SESSION['error'] = 'Debe seleccionar un cliente válido.';
        $this->redirect('venta/create');
    }

    // Verificar que el cliente exista
    $clienteModel = new Cliente();
    if (!$clienteModel->find($id_cliente)) {
        $_SESSION['error'] = 'Cliente no encontrado.';
        $this->redirect('venta/create');
    }

    // ===== VALIDAR DETALLES =====
    if (
        empty($_POST['productos']) ||
        empty($_POST['cantidades']) ||
        empty($_POST['precios'])
    ) {
        $_SESSION['error'] = 'La venta debe tener al menos un producto.';
        $this->redirect('venta/create');
    }

    $detalles = [];
    foreach($_POST['productos'] as $i => $id_prod){

        $cantidad = floatval($_POST['cantidades'][$i]);
        $precio   = floatval($_POST['precios'][$i]);

        if (empty($id_prod) || $cantidad <= 0 || $precio <= 0) {
            $_SESSION['error'] = 'Cantidad y precio deben ser mayores a cero.';
            $this->redirect('venta/create');
        }

        $detalles[] = [
            'id_producto' => $id_prod,
            'cantidad' => $cantidad,
            'precio_unitario' => $precio,
            'subtotal' => $cantidad * $precio,
        ];
    }

    $data = [
        'id_cliente' => $id_cliente,
        'id_usuario' => $_SESSION['user_id'],
        'total_venta' => array_sum(array_column($detalles, 'subtotal'))
    ];

    try {
        $ventaModel = new Venta();
        $ventaModel->save($data, $detalles);
        $_SESSION['success'] = 'Venta registrada correctamente.';
        $this->redirect('venta/index');
    } catch (Exception $e) {
        $_SESSION['error'] = 'Error al registrar la venta.';
        $this->redirect('venta/create');
    }
}


    // 👁️ Ver detalle
   public function show($id){
    require_once __DIR__ . "/../Models/Venta.php";
    $ventaModel = new Venta();

    $venta = $ventaModel->find($id);
    $detalles = $ventaModel->detalles($id);

    // 🛡️ Protección: venta inválida o sin detalles
    if(!$venta || empty($detalles)){
        $_SESSION['error'] = 'Esta venta no tiene detalles asociados o fue eliminada.';
        $this->redirect('venta/index');
        return;
    }

    $this->view('venta/show', [
        'venta' => $venta,
        'detalles' => $detalles
    ]);
}


    /* =====================================================
       🚀 ENDPOINTS AJAX (AUTOCOMPLETE)
       ===================================================== */

    // 🔍 Buscar clientes
    public function buscarCliente(){
        require_once __DIR__ . "/../Models/Cliente.php";
        $q = $_GET['q'] ?? '';

        if(strlen($q) < 2){
            echo json_encode([]);
            exit;
        }

        $clientes = (new Cliente())->buscarPorNombre($q);
        header('Content-Type: application/json');
        echo json_encode($clientes);
        exit;
    }

    // 🔍 Buscar productos
    public function buscarProducto(){
        require_once __DIR__ . "/../Models/Producto.php";
        $q = $_GET['q'] ?? '';

        if(strlen($q) < 2){
            echo json_encode([]);
            exit;
        }

        $productos = (new Producto())->buscarPorNombre($q);
        header('Content-Type: application/json');
        echo json_encode($productos);
        exit;
    }

    public function detalle($id){
    require_once __DIR__ . '/../Models/Venta.php';

    $ventaModel = new Venta();

    $venta = $ventaModel->find($id);
    $detalles = $ventaModel->detalles($id);

    $this->view('venta/detalle', [
        'venta' => $venta,
        'detalles' => $detalles
    ]);
}

}
