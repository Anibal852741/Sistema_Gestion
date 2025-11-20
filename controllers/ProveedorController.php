<?php
require_once ROOT_PATH . 'models/Proveedor.php';

class ProveedorController {
    private $proveedor;

    public function __construct() {
        $this->proveedor = new Proveedor();
    }

    public function index() {
        $proveedores = $this->proveedor->getAll();
        require ROOT_PATH . 'views/proveedores/index.php';
    }

    public function create() {
        require ROOT_PATH . 'views/proveedores/create.php';
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nombre' => $_POST['nombre'],
                'ruc' => $_POST['ruc'],
                'direccion' => $_POST['direccion'],
                'telefono' => $_POST['telefono'],
                'email' => $_POST['email'],
                'estado' => $_POST['estado']
            ];

            $this->proveedor->create($data);
            header('Location: index.php?controller=proveedor&action=index');
        }
    }

    public function edit($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nombre' => $_POST['nombre'],
                'ruc' => $_POST['ruc'],
                'direccion' => $_POST['direccion'],
                'telefono' => $_POST['telefono'],
                'email' => $_POST['email'],
                'estado' => $_POST['estado']
            ];

            $this->proveedor->update($id, $data);
            header('Location: index.php?controller=proveedor&action=index');
            exit();
        } else {
            $proveedor = $this->proveedor->getById($id);
            require ROOT_PATH . 'views/proveedores/edit.php';
        }
    }

    public function delete($id) {
        $this->proveedor->delete($id);
        header('Location: index.php?controller=proveedor&action=index');
    }
}
?>