<?php
class DashboardController extends BaseController {
    public function __construct(){
        if(empty($_SESSION['user_id'])){
            $this->redirect('auth/login');
        }
    }

    public function index(){
        require_once __DIR__ . "/../Models/Producto.php";
        require_once __DIR__ . "/../Models/Model.php";

        $productoModel = new Producto();
        $productos = $productoModel->all();
        $lowStock = array_filter($productos, fn($p)=> $p['stock_actual'] <= $p['stock_minimo']);

        // ✅ Totales de cada tabla
        $db = (new Model())->getDB();
        $counts = [
            'productos'  => $db->query("SELECT COUNT(*) FROM producto")->fetchColumn(),
            'categorias' => $db->query("SELECT COUNT(*) FROM categoria")->fetchColumn(),
            'clientes'   => $db->query("SELECT COUNT(*) FROM cliente")->fetchColumn(),
            'ventas'     => $db->query("SELECT COUNT(*) FROM venta")->fetchColumn(),
            'usuarios'   => $db->query("SELECT COUNT(*) FROM usuario")->fetchColumn(),
            'proveedores'  => $db->query("SELECT COUNT(*) FROM proveedor")->fetchColumn(),
            'ingresos'  => $db->query("SELECT COUNT(*) FROM ingreso_inventario")->fetchColumn(),
            'movimientos'  => $db->query("SELECT COUNT(*) FROM historial_stock")->fetchColumn(),
        ];

        $this->view('dashboard/index', [
            'productos' => $productos,
            'lowStock'  => $lowStock,
            'counts'    => $counts
        ]);
    }
}
