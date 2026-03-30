<?php
class Categoria extends Model {
    public function all(){
        $stmt = $this->db->query("SELECT id_categoria, nombre_categoria, descripcion FROM categoria ORDER BY id_categoria DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find($id){
        $stmt = $this->db->prepare("SELECT id_categoria, nombre_categoria, descripcion FROM categoria WHERE id_categoria = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function save($data){
        // Normalizar datos (evitar índices no definidos)
        $nombre = $data['nombre_categoria'] ?? null;
        $descripcion = $data['descripcion'] ?? null;

        if(!empty($data['id_categoria'])){
            // Editar
            $stmt = $this->db->prepare("UPDATE categoria SET nombre_categoria = ?, descripcion = ? WHERE id_categoria = ?");
            return $stmt->execute([$nombre, $descripcion, $data['id_categoria']]);
        } else {
            // Crear
            $stmt = $this->db->prepare("INSERT INTO categoria (nombre_categoria, descripcion) VALUES (?, ?)");
            return $stmt->execute([$nombre, $descripcion]);
        }
    }

    //buscador
    public function search($q){
        $stmt = $this->db->prepare("
            SELECT *
            FROM categoria
            WHERE LOWER(nombre_categoria) LIKE ?
            ORDER BY id_categoria DESC
        ");

        $stmt->execute(['%' . strtolower($q) . '%']);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    //end buscador
    
    public function buscarPorNombreExacto($nombre, $id = null){
    $sql = "
        SELECT id_categoria
        FROM categoria
        WHERE UPPER(TRIM(nombre_categoria)) = ?
    ";

    // 🔥 evitar conflicto al editar
    if ($id) {
        $sql .= " AND id_categoria != ?";
    }

    $stmt = $this->db->prepare($sql);

    if ($id) {
        $stmt->execute([$nombre, $id]);
    } else {
        $stmt->execute([$nombre]);
    }

    return $stmt->fetch(PDO::FETCH_ASSOC);
}

    public function delete($id){
        $stmt = $this->db->prepare("DELETE FROM categoria WHERE id_categoria = ?");
        return $stmt->execute([$id]);
    }

}
