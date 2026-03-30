<?php
class Autor extends Model {

    public function all(){
        $stmt = $this->db->query("SELECT * FROM autores ORDER BY id_autor DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find($id){
        $stmt = $this->db->prepare("SELECT * FROM autores WHERE id_autor = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function save($data){
        $nombre_autor = $data['nombre_autor'] ?? '';
        $apellido_paterno = $data['apellido_paterno'] ?? '';
        $apellido_materno = $data['apellido_materno'] ?? '';
        $celular = $data['celular'] ?? '';
        $nacionalidad = $data['nacionalidad'] ?? '';
        $direccion = $data['direccion'] ?? '';

        if(!empty($data['id_autor'])){
            $stmt = $this->db->prepare("
                UPDATE autores 
                SET nombre_autor=?, apellido_paterno=?, apellido_materno=?, celular=?, nacionalidad=?, direccion=? 
                WHERE id_autor=?
            ");
            return $stmt->execute([
                $nombre_autor, $apellido_paterno, $apellido_materno,
                $celular, $nacionalidad, $direccion, $data['id_autor']
            ]);
        } else {
            $stmt = $this->db->prepare("
                INSERT INTO autores 
                (nombre_autor, apellido_paterno, apellido_materno, celular, nacionalidad, direccion, fecha_registro) 
                VALUES (?, ?, ?, ?, ?, ?, NOW())
            ");
            return $stmt->execute([
                $nombre_autor, $apellido_paterno, $apellido_materno,
                $celular, $nacionalidad, $direccion
            ]);
        }
    }

    public function delete($id){
        $stmt = $this->db->prepare("DELETE FROM autores WHERE id_autor = ?");
        return $stmt->execute([$id]);
    }

    // ===== AUTOCOMPLETE =====
    public function buscarPorNombre($texto){
        $sql = "
            SELECT 
                id_autor,
                CONCAT(nombre_autor, ' ', apellido_paterno, ' ', apellido_materno) AS nombre_autor
            FROM autores
            WHERE 
                nombre_autor LIKE :texto
                OR apellido_paterno LIKE :texto
                OR apellido_materno LIKE :texto
            ORDER BY nombre_autor
            LIMIT 10
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':texto', '%' . $texto . '%', PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ===== EVITAR DUPLICADOS =====
    public function buscarExacto($nombre, $apPaterno, $apMaterno){
    $sql = "
        SELECT id_autor
        FROM autores
        WHERE 
            UPPER(TRIM(nombre_autor)) = ?
            AND UPPER(TRIM(apellido_paterno)) = ?
            AND UPPER(TRIM(apellido_materno)) = ?
        LIMIT 1
    ";

    $stmt = $this->db->prepare($sql);
    $stmt->execute([$nombre, $apPaterno, $apMaterno]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
}
    // ===== CREAR AUTOR DESDE PRODUCTO =====
    public function crear($data){
        $sql = "
            INSERT INTO autores 
            (nombre_autor, apellido_paterno, apellido_materno, fecha_registro)
            VALUES (:nombre, :ap_paterno, :ap_materno, NOW())
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':nombre' => $data['nombre_autor'],
            ':ap_paterno' => $data['apellido_paterno'],
            ':ap_materno' => $data['apellido_materno']
        ]);

        return $this->db->lastInsertId();
    }

    // ===== BUSCADOR PARA LISTADO DE AUTORES =====
public function search($q){
    $stmt = $this->db->prepare("
        SELECT *
        FROM autores
        WHERE 
            LOWER(nombre_autor) LIKE ?
            OR LOWER(apellido_paterno) LIKE ?
            OR LOWER(apellido_materno) LIKE ?
        ORDER BY id_autor DESC
    ");

    $like = '%' . strtolower($q) . '%';
    $stmt->execute([$like, $like, $like]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

}
