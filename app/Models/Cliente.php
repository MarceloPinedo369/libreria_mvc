<?php
class Cliente extends Model {

    /* ===============================
       📋 LISTADOS BÁSICOS
       =============================== */

    public function all(){
        $stmt = $this->db->query("
            SELECT *
            FROM cliente
            ORDER BY id_cliente DESC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find($id){
        $stmt = $this->db->prepare("
            SELECT *
            FROM cliente
            WHERE id_cliente = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /* ===============================
       💾 GUARDAR / EDITAR
       =============================== */

    public function save($data){
        $nombre    = $data['nombre'] ?? null;
        $apellido  = $data['apellido'] ?? null;
        $ci        = $data['ci'] ?? null;
        $telefono  = $data['telefono'] ?? null;
        $direccion = $data['direccion'] ?? null;
        $email     = $data['email'] ?? null;

        if(!empty($data['id_cliente'])){
            // ✏️ Editar
            $stmt = $this->db->prepare("
                UPDATE cliente 
                SET nombre=?, apellido=?, ci=?, telefono=?, direccion=?, email=? 
                WHERE id_cliente=?
            ");
            return $stmt->execute([
                $nombre, $apellido, $ci, $telefono, $direccion, $email, $data['id_cliente']
            ]);
        } else {
            // ➕ Nuevo
            $stmt = $this->db->prepare("
                INSERT INTO cliente 
                (nombre, apellido, ci, telefono, direccion, email, fecha_registro) 
                VALUES (?, ?, ?, ?, ?, ?, NOW())
            ");
            return $stmt->execute([
                $nombre, $apellido, $ci, $telefono, $direccion, $email
            ]);
        }
    }

    /* ===============================
       🔍 BUSCADOR GENERAL (pantallas)
       =============================== */

    public function search($q){
        $stmt = $this->db->prepare("
            SELECT *
            FROM cliente
            WHERE 
                LOWER(nombre) LIKE ?
                OR LOWER(apellido) LIKE ?
                OR ci LIKE ?
            ORDER BY id_cliente DESC
        ");

        $like = '%' . strtolower($q) . '%';
        $stmt->execute([$like, $like, $like]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /* ===============================
       ⚡ AUTOCOMPLETE (VENTAS)
       =============================== */

    public function buscarPorNombre($texto){
        $stmt = $this->db->prepare("
            SELECT 
                id_cliente,
                CONCAT(nombre, ' ', apellido) AS nombre_completo,
                ci
            FROM cliente
            WHERE 
                nombre LIKE :q
                OR apellido LIKE :q
                OR ci LIKE :q
            ORDER BY nombre
            LIMIT 10
        ");

        $stmt->bindValue(':q', '%' . $texto . '%', PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarPorCiExacto($ci, $id = null){
    $sql = "
        SELECT id_cliente
        FROM cliente
        WHERE TRIM(ci) = ?
    ";

    // 🔥 evitar conflicto al editar
    if ($id) {
        $sql .= " AND id_cliente != ?";
    }

    $stmt = $this->db->prepare($sql);

    if ($id) {
        $stmt->execute([$ci, $id]);
    } else {
        $stmt->execute([$ci]);
    }

    return $stmt->fetch(PDO::FETCH_ASSOC);
}

    /* ===============================
       🗑️ ELIMINAR
       =============================== */

    public function delete($id){
        $stmt = $this->db->prepare("
            DELETE FROM cliente
            WHERE id_cliente = ?
        ");
        return $stmt->execute([$id]);
    }
}
