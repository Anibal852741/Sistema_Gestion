<?php
require_once 'includes/database.php';
// Asumo que la clase Database tiene un método escape() para prevenir inyección SQL.

class Proveedor {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    // CREATE
    public function create($data) {
        $sql = "INSERT INTO proveedores (nombre, ruc, direccion, telefono, email, estado) 
                VALUES (?, ?, ?, ?, ?, ?)";
        $params = [
            $data['nombre'],
            $data['ruc'],
            $data['direccion'],
            $data['telefono'],
            $data['email'],
            $data['estado']
        ];
        return $this->db->execute($sql, $params);
    }

    // READ
    public function getAll() {
        $sql = "SELECT * FROM proveedores ORDER BY nombre ASC";
        return $this->db->query($sql);
    }

    // READ BY ID
    public function getById($id) {
        $sql = "SELECT * FROM proveedores WHERE id = ?";
        $result = $this->db->query($sql, [(int)$id]);
        return $result ? $result[0] : null;
    }

    // UPDATE
    public function update($id, $data) {
        $sql = "UPDATE proveedores SET 
                nombre = ?,
                ruc = ?,
                direccion = ?,
                telefono = ?,
                email = ?,
                estado = ?
                WHERE id = ?";
        $params = [
            $data['nombre'],
            $data['ruc'],
            $data['direccion'],
            $data['telefono'],
            $data['email'],
            $data['estado'],
            (int)$id
        ];
        $this->db->execute($sql, $params);
    }

    // DELETE (Borrado Lógico)
    public function delete($id) {
        $sql = "UPDATE proveedores SET estado = 'Inactivo' WHERE id = ?";
        $this->db->execute($sql, [(int)$id]);
    }
}
?>