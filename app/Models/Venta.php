<?php
class Venta extends Model {
    public function all(){
        $stmt = $this->db->query("
            SELECT v.*, u.nombre AS usuario_nombre, u.apellido AS usuario_apellido, 
                   c.nombre AS cliente_nombre, c.apellido AS cliente_apellido
            FROM venta v
            INNER JOIN usuario u ON v.id_usuario = u.id_usuario
            INNER JOIN cliente c ON v.id_cliente = c.id_cliente
            ORDER BY v.id_venta DESC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

        // 🔍 BUSCADOR DE VENTAS
public function search($q){
    $stmt = $this->db->prepare("
        SELECT DISTINCT
            v.*,
            c.nombre AS cliente_nombre,
            c.apellido AS cliente_apellido,
            u.nombre AS usuario_nombre,
            u.apellido AS usuario_apellido
        FROM venta v
        INNER JOIN detalle_venta d ON d.id_venta = v.id_venta
        INNER JOIN cliente c ON v.id_cliente = c.id_cliente
        INNER JOIN usuario u ON v.id_usuario = u.id_usuario
        WHERE 
            LOWER(c.nombre) LIKE ?
            OR LOWER(c.apellido) LIKE ?
            OR DATE(v.fecha_venta) LIKE ?
        ORDER BY v.id_venta DESC
    ");

    $like = '%' . strtolower($q) . '%';
    $stmt->execute([$like, $like, $like]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
    //END BUSCADOR

    public function find($id){
        $stmt = $this->db->prepare("SELECT * FROM venta WHERE id_venta = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function detalles($id_venta){
        $stmt = $this->db->prepare("
            SELECT d.*, p.nombre 
            FROM detalle_venta d
            INNER JOIN producto p ON d.id_producto = p.id_producto
            WHERE d.id_venta = ?
        ");
        $stmt->execute([$id_venta]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function save($data, $detalles){
    try {
        $this->db->beginTransaction();

        // Insertar cabecera
        $stmt = $this->db->prepare("
            INSERT INTO venta (id_cliente, id_usuario, fecha_venta, total_venta, estado) 
            VALUES (?, ?, NOW(), ?, 'completado')
        ");
        $stmt->execute([
            $data['id_cliente'],
            $data['id_usuario'],
            $data['total_venta']

        ]);

        $id_venta = $this->db->lastInsertId();

        // Insertar detalles y actualizar stock
        foreach ($detalles as $d) {

            // Verificar stock actual
            $stmt = $this->db->prepare(
                "SELECT stock_actual, stock_minimo FROM producto WHERE id_producto = ? FOR UPDATE"
            );
            $stmt->execute([$d['id_producto']]);
            $producto = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$producto) {
                throw new Exception('Producto no encontrado.');
            }

            if ($producto['stock_actual'] < $d['cantidad']) {
                throw new Exception('Stock insuficiente para uno o más productos.');
            }

            // Insertar detalle
            $stmt = $this->db->prepare("
                INSERT INTO detalle_venta 
                (id_venta, id_producto, cantidad, precio_unitario, subtotal) 
                VALUES (?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $id_venta,
                $d['id_producto'],
                $d['cantidad'],
                $d['precio_unitario'],
                $d['subtotal']
            ]);

            // Descontar stock
            $this->db->prepare("
                UPDATE producto 
                SET stock_actual = stock_actual - ? 
                WHERE id_producto = ?
            ")->execute([$d['cantidad'], $d['id_producto']]);
        }

        $this->db->commit();
        return $id_venta;

    } catch(Exception $e){
        $this->db->rollBack();
        error_log($e->getMessage());
        throw new Exception('No se pudo registrar la venta.');
    }
}


    public function ventasPorDia(){
    $sql = "SELECT DATE(fecha_venta) AS fecha, SUM(total_venta) AS total, COUNT(*) AS cantidad
            FROM venta
            WHERE estado = 'completado'
            GROUP BY DATE(fecha_venta)
            ORDER BY fecha DESC";
    return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}

public function ventasPorMes(){
    $sql = "SELECT DATE_FORMAT(fecha_venta, '%Y-%m') AS fecha, SUM(total_venta) AS total, COUNT(*) AS cantidad
            FROM venta
            WHERE estado = 'completado'
            GROUP BY DATE_FORMAT(fecha_venta, '%Y-%m')
            ORDER BY fecha DESC";
    return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}

public function ventasPorAnio(){
    $sql = "SELECT YEAR(fecha_venta) AS fecha, SUM(total_venta) AS total, COUNT(*) AS cantidad
            FROM venta
            WHERE estado = 'completado'
            GROUP BY YEAR(fecha_venta)
            ORDER BY fecha DESC";
    return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}

public function ventasPorRango($desde, $hasta){
    $sql = "SELECT DATE(fecha_venta) AS fecha, SUM(total_venta) AS total, COUNT(*) AS cantidad
            FROM venta
            WHERE estado = 'completado' AND DATE(fecha_venta) BETWEEN ? AND ?
            GROUP BY DATE(fecha_venta)
            ORDER BY fecha DESC";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([$desde, $hasta]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

public function validarStock($detalles)
{
    foreach ($detalles as $item) {

        if (empty($item['id_producto'])) {
            continue;
        }

        $sql = "SELECT stock FROM producto WHERE id_producto = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $item['id_producto']]);
        $producto = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$producto) {
            return "Producto no encontrado";
        }

        if ($producto['stock'] < $item['cantidad']) {
            return "Stock insuficiente para el producto ID {$item['id_producto']}";
        }
    }

    return true;
}
}
