<?php
class Proveedor extends Model {

    public function all(){
        $stmt = $this->db->query("SELECT * FROM proveedor ORDER BY id_proveedor DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find($id){
        $stmt = $this->db->prepare("SELECT * FROM proveedor WHERE id_proveedor = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function save($data){
        $nombre    = $data['nombre'] ?? null;
        $contacto  = $data['contacto'] ?? null;
        $telefono  = $data['telefono'] ?? null;
        $email     = $data['email'] ?? null;
        $direccion = $data['direccion'] ?? null;

        if (!empty($data['id_proveedor'])) {
            // Editar proveedor existente
            $stmt = $this->db->prepare("UPDATE proveedor 
                SET nombre=?, contacto=?, telefono=?, email=?, direccion=? 
                WHERE id_proveedor=?");
            return $stmt->execute([$nombre, $contacto, $telefono, $email, $direccion, $data['id_proveedor']]);
        } else {
            // Nuevo proveedor
            $stmt = $this->db->prepare("INSERT INTO proveedor (nombre, contacto, telefono, email, direccion)
                VALUES (?, ?, ?, ?, ?)");
            return $stmt->execute([$nombre, $contacto, $telefono, $email, $direccion]);
        }
    }

        // 🔍 BUSCADOR
    public function search($q){
        $stmt = $this->db->prepare("
            SELECT *
            FROM proveedor
            WHERE 
                LOWER(nombre) LIKE ?
                OR LOWER(contacto) LIKE ?
                OR telefono LIKE ?
            ORDER BY id_proveedor DESC
        ");

        $like = '%' . strtolower($q) . '%';
        $stmt->execute([$like, $like, $like]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    //END BUSCADOR

    public function delete($id){
        $stmt = $this->db->prepare("DELETE FROM proveedor WHERE id_proveedor = ?");
        return $stmt->execute([$id]);
    }

    public function buscarPorNombre($texto){

    $stmt = $this->db->prepare("
        SELECT id_proveedor, nombre
        FROM proveedor
        WHERE nombre LIKE ?
        ORDER BY nombre
        LIMIT 10
    ");

    $stmt->execute(['%' . $texto . '%']);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

}
