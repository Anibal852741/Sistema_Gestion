<?php
require_once 'includes/database.php';
// Asumo que la clase Database tiene un método escape() para prevenir inyección SQL.

class Producto {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    // CREATE
    public function create($data) {
        $sql = "INSERT INTO productos (nombre, precio_venta, precio_costo, unidad_medida, codigo_interno, estado, stock, imagen) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $params = [
            $data['nombre'],
            (float)$data['precio_venta'],
            (float)$data['precio_costo'],
            $data['unidad_medida'],
            $data['codigo_interno'],
            $data['estado'],
            (int)$data['stock'],
            isset($data['imagen']) ? $data['imagen'] : NULL
        ];
        return $this->db->execute($sql, $params);
    }

    // READ
    public function getAll() {
        $sql = "SELECT * FROM productos ORDER BY nombre ASC";
        return $this->db->query($sql);
    }

    // READ ALL ACTIVE PRODUCTS
    public function getAllActive() {
        $sql = "SELECT * FROM productos WHERE estado = 'Activo' ORDER BY nombre ASC";
        return $this->db->query($sql);
    }

    // READ BY ID
    public function getById($id) {
        $sql = "SELECT * FROM productos WHERE id = ?";
        $result = $this->db->query($sql, [$id]);
        return $result ? $result[0] : null;
    }

    // UPDATE
    public function update($id, $data) {
        $sql = "UPDATE productos SET 
                nombre = ?,
                precio_venta = ?,
                precio_costo = ?,
                unidad_medida = ?,
                codigo_interno = ?,
                estado = ?,
                stock = ?
                WHERE id = ?";
        $params = [
            $data['nombre'],
            (float)$data['precio_venta'],
            (float)$data['precio_costo'],
            $data['unidad_medida'],
            $data['codigo_interno'],
            $data['estado'],
            (int)$data['stock'],
            (int)$id
        ];
        $this->db->execute($sql, $params);
    }

    // DELETE (Borrado Lógico)
    public function delete($id) {
        $sql = "UPDATE productos SET estado = 'Inactivo' WHERE id = ?";
        $this->db->execute($sql, [(int)$id]);
    }
}
?>