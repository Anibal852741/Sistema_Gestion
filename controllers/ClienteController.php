<?php
require_once ROOT_PATH . 'models/Cliente.php';

class ClienteController {
    private $cliente;

    public function __construct() {
        $this->cliente = new Cliente();
    }

    public function index() {
        $clientes = $this->cliente->getAll();
        require ROOT_PATH . 'views/clientes/index.php';
    }

    /**
     * Muestra el formulario para crear un nuevo cliente.
     */
    public function create() {
        require ROOT_PATH . 'views/clientes/create.php';
    }

    // Guarda el nuevo cliente en la base de datos.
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

            $this->cliente->create($data);
            header('Location: index.php?controller=cliente&action=index');
        }
    }

    /**
     * Muestra el formulario para editar un cliente existente.
     */
    public function edit($id) {
        $cliente = $this->cliente->getById($id);
        if (!$cliente) {
            die("Error: Cliente no encontrado.");
        }
        require ROOT_PATH . 'views/clientes/edit.php';
    }

    // Actualiza un cliente existente en la base de datos.
    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nombre' => $_POST['nombre'],
                'ruc' => $_POST['ruc'],
                'direccion' => $_POST['direccion'],
                'telefono' => $_POST['telefono'],
                'email' => $_POST['email'],
                'estado' => $_POST['estado']
            ];

            $this->cliente->update($id, $data);
            header('Location: index.php?controller=cliente&action=index');
        }
    }

    public function delete($id) {
        if (!$id) {
            die("Error: ID de cliente no proporcionado.");
        }
        $this->cliente->delete($id);
        header('Location: index.php?controller=cliente&action=index');
    }
}
?>