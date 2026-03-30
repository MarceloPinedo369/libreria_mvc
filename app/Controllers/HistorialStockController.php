<?php
class HistorialStockController extends BaseController {
    public function __construct(){
        if (empty($_SESSION['user_id'])) {
            $this->redirect('auth/login');
        }
    }

    public function index(){
        require_once __DIR__ . '/../Models/Model.php';
        $db = (new Model())->getDB();

        $sql = "SELECT h.*, p.nombre AS producto, u.nombre AS usuario
                FROM historial_stock h
                JOIN producto p ON h.id_producto = p.id_producto
                JOIN usuario u ON h.id_usuario = u.id_usuario
                ORDER BY h.fecha_movimiento DESC";
        $historial = $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);

        $this->view('historial/index', ['historial' => $historial]);
    }
}
