<?php
require_once 'includes/database.php';
// Asumo que la clase Database tiene un método escape() para prevenir inyección SQL.

class Cliente {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    // CREATE
    public function create($data) {
        $sql = "INSERT INTO clientes (nombre, ruc, direccion, telefono, email, estado) 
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
        return $this->db->query("SELECT * FROM clientes WHERE estado = 'Activo' ORDER BY nombre ASC");
    }

    // READ BY ID
    public function getById($id) {
        $sql = "SELECT * FROM clientes WHERE id = ?";
        $params = [(int)$id];
        $result = $this->db->query($sql, $params);
        return $result ? $result[0] : null;
    }

    // UPDATE
    public function update($id, $data) {
        $sql = "UPDATE clientes SET 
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
        $sql = "UPDATE clientes SET estado = 'Inactivo' WHERE id = ?";
        $params = [(int)$id];
        $this->db->execute($sql, $params);
    }
}
?>