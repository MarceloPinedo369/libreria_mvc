<?php
// Autoload de Composer
require_once __DIR__ . '/../../vendor/autoload.php';

use Dompdf\Dompdf;

class ReporteController extends BaseController {

    public function __construct(){
        if(empty($_SESSION['user_id'])){
            $this->redirect('auth/login');
        }
    }

    // Mostrar reportes en pantalla
    public function index(){
        require_once __DIR__ . '/../Models/Reporte.php';
        $model = new Reporte();

        $filtro = $_GET['filtro'] ?? 'dia';
        $desde  = $_GET['desde'] ?? date('Y-m-01');
        $hasta  = $_GET['hasta'] ?? date('Y-m-d');

        switch($filtro){
            case 'mes':
                $ventas = $model->ventasPorMes();
                break;
            case 'anio':
                $ventas = $model->ventasPorAnio();
                break;
            case 'rango':
                $ventas = $model->ventasPorRango($desde, $hasta);
                break;
            default:
                $ventas = $model->ventasPorDia();
        }

        $this->view('reporte/index', [
            'ventas' => $ventas,
            'filtro' => $filtro,
            'desde'  => $desde,
            'hasta'  => $hasta
        ]);
    }

    // Generar PDF
    public function pdf() {
        require_once __DIR__ . '/../Models/Reporte.php';
        $model = new Reporte();

        $filtro = $_GET['filtro'] ?? 'dia';
        $desde  = $_GET['desde'] ?? date('Y-m-01');
        $hasta  = $_GET['hasta'] ?? date('Y-m-d');

        switch($filtro){
            case 'mes':
                $ventas = $model->ventasPorMes();
                break;
            case 'anio':
                $ventas = $model->ventasPorAnio();
                break;
            case 'rango':
                $ventas = $model->ventasPorRango($desde, $hasta);
                break;
            default:
                $ventas = $model->ventasPorDia();
        }

        // Capturar la vista HTML
        ob_start();
        require __DIR__ . '/../Views/reporte/pdf.php';
        $html = ob_get_clean();

        // Instanciar DOMPDF y generar PDF
        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        // Enviar PDF al navegador
        $dompdf->stream("reporte_ventas.pdf", ["Attachment" => false]);
    }

}

