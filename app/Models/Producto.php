<?php
class Producto extends Model {

    public function all() {
    $stmt = $this->db->query("SELECT * FROM producto ORDER BY id_producto DESC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

    /* ===============================
       📊 CONTAR REGISTROS (PAGINACIÓN)
       =============================== */
    public function countAll($q = null){
        if($q){
            $stmt = $this->db->prepare("
                SELECT COUNT(*) 
                FROM producto 
                WHERE LOWER(nombre) LIKE ?
            ");
            $stmt->execute(['%' . strtolower($q) . '%']);
        } else {
            $stmt = $this->db->query("SELECT COUNT(*) FROM producto");
        }

        return $stmt->fetchColumn();
    }

    /* ===============================
       📋 LISTADO CON PAGINACIÓN
       =============================== */
    public function paginate($limit, $offset, $q = null){

        if($q){
            $stmt = $this->db->prepare("
                SELECT 
                    p.*, 
                    c.nombre_categoria,
                    CONCAT(a.nombre_autor, ' ', a.apellido_paterno, ' ', a.apellido_materno) AS autor
                FROM producto p 
                LEFT JOIN categoria c ON p.id_categoria = c.id_categoria
                LEFT JOIN autores a ON p.id_autor = a.id_autor
                WHERE LOWER(p.nombre) LIKE ?
                ORDER BY p.id_producto DESC
                LIMIT ? OFFSET ?
            ");

            $stmt->bindValue(1, '%' . strtolower($q) . '%', PDO::PARAM_STR);
            $stmt->bindValue(2, (int)$limit, PDO::PARAM_INT);
            $stmt->bindValue(3, (int)$offset, PDO::PARAM_INT);

        } else {

            $stmt = $this->db->prepare("
                SELECT 
                    p.*, 
                    c.nombre_categoria,
                    CONCAT(a.nombre_autor, ' ', a.apellido_paterno, ' ', a.apellido_materno) AS autor
                FROM producto p 
                LEFT JOIN categoria c ON p.id_categoria = c.id_categoria
                LEFT JOIN autores a ON p.id_autor = a.id_autor
                ORDER BY p.id_producto DESC
                LIMIT ? OFFSET ?
            ");

            $stmt->bindValue(1, (int)$limit, PDO::PARAM_INT);
            $stmt->bindValue(2, (int)$offset, PDO::PARAM_INT);
        }

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /* ===============================
       🔎 BUSCAR POR ID (EDITAR)
       =============================== */
    public function find($id){
        $stmt = $this->db->prepare("
            SELECT 
                p.*, 
                c.nombre_categoria,
                CONCAT(a.nombre_autor, ' ', a.apellido_paterno, ' ', a.apellido_materno) AS autor
            FROM producto p 
            LEFT JOIN categoria c ON p.id_categoria = c.id_categoria
            LEFT JOIN autores a ON p.id_autor = a.id_autor
            WHERE p.id_producto = ?
        ");

        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /* ===============================
       💾 GUARDAR / EDITAR
       =============================== */
    public function save($data){

        $precio_compra = floatval($data['precio_compra'] ?? 0);
        $precio_venta  = floatval($data['precio_venta'] ?? 0);

        if ($precio_compra < 0 || $precio_venta < 0) {
            throw new Exception('Los precios no pueden ser negativos');
        }

        if ($precio_venta < $precio_compra) {
            throw new Exception('El precio de venta no puede ser menor al de compra');
        }

        $stock_actual = max(0, (int)($data['stock_actual'] ?? 0));
        $stock_minimo = max(0, (int)($data['stock_minimo'] ?? 0));

        $estado = ($stock_actual <= $stock_minimo) ? 'inactivo' : 'activo';

        $idAutor = !empty($data['id_autor']) ? $data['id_autor'] : null;

        // 🔥 VALIDACIÓN DE CÓDIGO DE BARRAS
    $stmt = $this->db->prepare("
        SELECT COUNT(*) FROM producto 
        WHERE codigo_barras = ? AND id_producto != ?
    ");
    $stmt->execute([
        $data['codigo_barras'],
        $data['id_producto'] ?? 0
    ]);

    if ($stmt->fetchColumn() > 0) {
        throw new Exception("El código de barras ya existe");
    }

        if(!empty($data['id_producto'])){
            $stmt = $this->db->prepare("
                UPDATE producto 
                SET codigo_barras=?, nombre=?, descripcion=?, id_categoria=?, id_autor=?,
                    precio_compra=?, precio_venta=?, stock_actual=?, stock_minimo=?, estado=? 
                WHERE id_producto=?
            ");
            return $stmt->execute([
                $data['codigo_barras'],
                $data['nombre'],
                $data['descripcion'],
                $data['id_categoria'],
                $idAutor,
                $precio_compra,
                $precio_venta,
                $stock_actual,
                $stock_minimo,
                $estado,
                $data['id_producto']
            ]);
        } else {
            $stmt = $this->db->prepare("
                INSERT INTO producto 
                (codigo_barras, nombre, descripcion, id_categoria, id_autor,
                 precio_compra, precio_venta, stock_actual, stock_minimo, estado) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            return $stmt->execute([
                $data['codigo_barras'],
                $data['nombre'],
                $data['descripcion'],
                $data['id_categoria'],
                $idAutor,
                $precio_compra,
                $precio_venta,
                $stock_actual,
                $stock_minimo,
                $estado
            ]);
        }
    }

    /* ===============================
       🗑️ ELIMINAR
       =============================== */
    public function delete($id){
        $stmt = $this->db->prepare("
            DELETE FROM producto
            WHERE id_producto = ?
        ");
        return $stmt->execute([$id]);
    }

    /* ===============================
   🔎 AUTOCOMPLETE PRODUCTO
=============================== */

public function buscarPorNombre($texto){

    $stmt = $this->db->prepare("
        SELECT id_producto, nombre, stock_actual, precio_venta
        FROM producto
        WHERE nombre LIKE ?
        ORDER BY nombre
        LIMIT 10
    ");

    $stmt->execute(['%' . $texto . '%']);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
}