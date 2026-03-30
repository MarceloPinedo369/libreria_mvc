<?php
class IngresoInventario extends Model {

    public function all(){
        $sql = "SELECT i.*, 
                       p.nombre AS nombre_producto, 
                       pr.nombre AS nombre_proveedor,
                       u.nombre AS nombre_usuario
                FROM ingreso_inventario i
                JOIN producto p ON i.id_producto = p.id_producto
                LEFT JOIN proveedor pr ON i.id_proveedor = pr.id_proveedor
                JOIN usuario u ON i.id_usuario = u.id_usuario
                ORDER BY i.fecha_ingreso DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find($id){
        $stmt = $this->db->prepare("SELECT * FROM ingreso_inventario WHERE id_ingreso = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function save($data){
        $id_producto = $data['id_producto'] ?? null;
        $id_proveedor = $data['id_proveedor'] ?: null;
        $id_usuario = $_SESSION['user_id'];
        $cantidad = $data['cantidad'] ?? 0;
        $costo_total = $data['costo_total'] ?? 0;

        // Verificamos si es edición o nuevo registro
        if (!empty($data['id_ingreso'])) {
            $stmt = $this->db->prepare("UPDATE ingreso_inventario 
                SET id_producto=?, id_proveedor=?, cantidad=?, costo_total=? 
                WHERE id_ingreso=?");
            return $stmt->execute([$id_producto, $id_proveedor, $cantidad, $costo_total, $data['id_ingreso']]);
        } 
        else {
            // 🔹 Insertar nuevo ingreso
            $stmt = $this->db->prepare("INSERT INTO ingreso_inventario 
                (id_producto, id_proveedor, id_usuario, cantidad, costo_total, fecha_ingreso)
                VALUES (?, ?, ?, ?, ?, NOW())");
            $ok = $stmt->execute([$id_producto, $id_proveedor, $id_usuario, $cantidad, $costo_total]);

            if ($ok) {
                // 🔹 Obtener stock actual
                $stmtStock = $this->db->prepare("SELECT stock_actual FROM producto WHERE id_producto = ?");
                $stmtStock->execute([$id_producto]);
                $stockAnterior = (int)$stmtStock->fetchColumn();

                /**
                 * 🔸 Lógica mejorada:
                 * Si el producto está por debajo del stock mínimo y se hace un ingreso,
                 * el nuevo stock será IGUAL a la cantidad ingresada (reemplazo),
                 * no una suma del anterior + nuevo.
                 */
                $stmtMin = $this->db->prepare("SELECT stock_minimo FROM producto WHERE id_producto = ?");
                $stmtMin->execute([$id_producto]);
                $stockMinimo = (int)$stmtMin->fetchColumn();

                if ($stockAnterior <= $stockMinimo) {
                    // 👉 Si el stock estaba bajo, reemplazamos con el nuevo ingreso
                    $nuevoStock = $cantidad;
                } else {
                    // 👉 Si el stock estaba bien, sumamos normalmente
                    $nuevoStock = $stockAnterior + $cantidad;
                }

                // 🔹 Actualizar el producto con el nuevo stock
                $update = $this->db->prepare("UPDATE producto SET stock_actual = ? WHERE id_producto = ?");
                $update->execute([$nuevoStock, $id_producto]);

                // 🔹 Registrar movimiento en historial
                $stmtHistorial = $this->db->prepare("INSERT INTO historial_stock 
                    (id_producto, id_usuario, stock_anterior, stock_nuevo, diferencia, motivo)
                    VALUES (?, ?, ?, ?, ?, ?)");
                $diferencia = $nuevoStock - $stockAnterior;
                $motivo = 'Ingreso de inventario';
                $stmtHistorial->execute([$id_producto, $_SESSION['user_id'], $stockAnterior, $nuevoStock, $diferencia, $motivo]);
            }

            return $ok;
        }
    }

    public function delete($id){
        $stmt = $this->db->prepare("DELETE FROM ingreso_inventario WHERE id_ingreso = ?");
        return $stmt->execute([$id]);
    }
}
