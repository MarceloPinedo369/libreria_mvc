<?php
class Usuario extends Model {
    public function all(){
        $stmt = $this->db->query("SELECT id_usuario, nombre, apellido, email, rol, fecha_registro FROM usuario ORDER BY id_usuario DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

public function crear($data) {
    try {

        $hash = password_hash($data['password'], PASSWORD_DEFAULT);

        $sql = "INSERT INTO usuario 
                (nombre, apellido, email, contraseña, rol, fecha_registro)
                VALUES (?, ?, ?, ?, ?, NOW())";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            $data['nombre'],
            $data['apellido'],
            $data['email'],
            $hash,
            $data['rol']
        ]);

        return true;

    } catch (PDOException $e) {

        if ($e->getCode() == 23000) {
            throw new Exception("El correo ya está registrado.");
        }

        throw $e;
    }
}


public function eliminar($id) {
    $sql = "DELETE FROM usuario WHERE id_usuario = ?";
    $stmt = $this->db->prepare($sql);
    return $stmt->execute([$id]);
}



    public function findByEmail($email){
        // Nota: tu columna real en la BD es `contraseña` con ñ
        $stmt = $this->db->prepare("
            SELECT id_usuario, nombre, apellido, email, contraseña AS contrasena, rol 
            FROM usuario 
            WHERE email = ?
            LIMIT 1
        ");
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    public function find($id){
        $stmt = $this->db->prepare("SELECT * FROM usuario WHERE id_usuario = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

public function save($data){
    try {
        $nombre = $data['nombre'];
        $apellido = $data['apellido'];
        $email = $data['email'];
        $rol = $data['rol'] ?? 'usuario';

        $password = !empty($data['contrasena'])
            ? password_hash($data['contrasena'], PASSWORD_BCRYPT)
            : null;

        if(!empty($data['id_usuario'])){
            if($password){
                $stmt = $this->db->prepare(
                    "UPDATE usuario 
                     SET nombre=?, apellido=?, email=?, contraseña=?, rol=? 
                     WHERE id_usuario=?"
                );
                $stmt->execute([$nombre,$apellido,$email,$password,$rol,$data['id_usuario']]);
            } else {
                $stmt = $this->db->prepare(
                    "UPDATE usuario 
                     SET nombre=?, apellido=?, email=?, rol=? 
                     WHERE id_usuario=?"
                );
                $stmt->execute([$nombre,$apellido,$email,$rol,$data['id_usuario']]);
            }
        } else {
            $stmt = $this->db->prepare(
                "INSERT INTO usuario 
                 (nombre, apellido, email, contraseña, rol, fecha_registro)
                 VALUES (?, ?, ?, ?, ?, NOW())"
            );
            $stmt->execute([$nombre,$apellido,$email,$password,$rol]);
        }

        return true;

    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            throw new Exception("El correo ya está registrado por otro usuario.");
        }
        throw $e;
    }
}


    public function delete($id) {
    try {
        $stmt = $this->db->prepare(
            "DELETE FROM usuario WHERE id_usuario = ?"
        );
        return $stmt->execute([$id]);
    } catch (PDOException $e) {

        // Código MySQL de violación de clave foránea
        if ($e->getCode() == 23000) {
            throw new Exception(
                "No se puede eliminar el usuario porque tiene registros asociados."
            );
        }

        throw $e; // cualquier otro error
    }
}

//para cambiar usuario
public function actualizarEmail($id, $email) {
    $sql = "UPDATE usuario SET email = ? WHERE id_usuario = ?";
    $stmt = $this->db->prepare($sql);
    return $stmt->execute([$email, $id]);
}

public function actualizarPassword($id, $password) {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $sql = "UPDATE usuario SET contraseña = ? WHERE id_usuario = ?";
    $stmt = $this->db->prepare($sql);
    return $stmt->execute([$hash, $id]);
}

//end para cambiar usuario


public function count() {
    $stmt = $this->db->query("SELECT COUNT(*) FROM usuario");
    return $stmt->fetchColumn();
}

}
