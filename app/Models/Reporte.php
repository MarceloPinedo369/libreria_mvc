<?php
class Reporte extends Model {

    // Reporte por día → solo del mes actual
    public function ventasPorDia() {
        $hoy = date('Y-m-d');
        $sql = "
            SELECT 
                DATE(v.fecha_venta) AS fecha,
                COUNT(v.id_venta) AS cantidad,
                SUM(v.total_venta) AS total
            FROM venta v
            WHERE v.estado <> 'anulada'
              AND DATE(v.fecha_venta) = :hoy
            GROUP BY DATE(v.fecha_venta)
            ORDER BY fecha DESC
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':hoy' => $hoy]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Reporte por mes → solo del año y mes actual
    public function ventasPorMes() {
        $anioMes = date('Y-m'); // Ej: 2026-01
        $sql = "
            SELECT 
                DATE_FORMAT(v.fecha_venta, '%Y-%m-%d') AS fecha,
                COUNT(v.id_venta) AS cantidad,
                SUM(v.total_venta) AS total
            FROM venta v
            WHERE v.estado <> 'anulada'
              AND DATE_FORMAT(v.fecha_venta, '%Y-%m') = :anioMes
            GROUP BY DATE(v.fecha_venta)
            ORDER BY fecha DESC
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':anioMes' => $anioMes]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Reporte por año → solo del año actual
    public function ventasPorAnio() {
        $anio = date('Y'); // Ej: 2026
        $sql = "
            SELECT 
                DATE(v.fecha_venta) AS fecha,
                COUNT(v.id_venta) AS cantidad,
                SUM(v.total_venta) AS total
            FROM venta v
            WHERE v.estado <> 'anulada'
              AND YEAR(v.fecha_venta) = :anio
            GROUP BY DATE(v.fecha_venta)
            ORDER BY fecha DESC
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':anio' => $anio]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Reporte por rango de fechas → correcto
    public function ventasPorRango($desde, $hasta) {
        $sql = "
            SELECT 
                DATE(v.fecha_venta) AS fecha,
                COUNT(v.id_venta) AS cantidad,
                SUM(v.total_venta) AS total
            FROM venta v
            WHERE v.estado <> 'anulada'
              AND DATE(v.fecha_venta) BETWEEN :desde AND :hasta
            GROUP BY DATE(v.fecha_venta)
            ORDER BY fecha ASC
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':desde' => $desde,
            ':hasta' => $hasta
        ]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
