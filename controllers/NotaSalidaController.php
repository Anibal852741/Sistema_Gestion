<?php
require_once ROOT_PATH . 'models/NotaSalida.php';
require_once ROOT_PATH . 'models/Cliente.php';
require_once ROOT_PATH . 'models/Producto.php';

class NotaSalidaController {
    private $notaSalida;
    private $cliente;
    private $producto;

    public function __construct() {
        $this->notaSalida = new NotaSalida();
        $this->cliente = new Cliente();
        $this->producto = new Producto();
    }

    public function index() {
        $ordenes = $this->notaSalida->getAll();
        require ROOT_PATH . 'views/notas_salida/index.php';
    }

    public function view($id) {
        $orden = $this->notaSalida->getById($id);
        $detalles = $this->notaSalida->getDetalles($id);
        require ROOT_PATH . 'views/notas_salida/view.php';
    }

    public function create_view() {
        $clientes = $this->cliente->getAll();
        $productos = $this->producto->getAllActive();
        require ROOT_PATH . 'views/notas_salida/create.php';
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!isset($_SESSION['user_id']) || !is_numeric($_SESSION['user_id']) || $_SESSION['user_id'] <= 0) {
                $_SESSION['error_message'] = 'Debe iniciar sesión para realizar esta acción.';
                header('Location: ' . BASE_URL . 'views/auth/login.php');
                exit();
            }
            error_log("DEBUG: user_id from session in NotaSalidaController: " . ($_SESSION['user_id'] ?? 'NULL'));
            $_POST['user_id'] = $_SESSION['user_id'];
            $notaSalidaId = $this->notaSalida->create($_POST);
            if ($notaSalidaId === false) {
                $_SESSION['error_message'] = 'Error al crear la nota de salida. Asegúrese de que haya productos válidos y que el usuario esté autenticado.';
                header('Location: index.php?controller=notaSalida&action=create_view');
                exit();
            }
            header('Location: index.php?controller=notaSalida&action=index');
        }
    }

    public function delete($id) {
        $this->notaSalida->delete($id);
        header('Location: index.php?controller=notaSalida&action=index');
    }

    /**
     * Prepara los datos y muestra la vista de impresión para una nota de salida.
     */
    public function print($id) {
        if (!$id) {
            die("Error: ID de orden no proporcionado.");
        }
        $orden = $this->notaSalida->getById($id);
        if (!$orden) {
            die("Error: Nota de salida no encontrada.");
        }
        $detalles = $this->notaSalida->getDetalles($id);

        require ROOT_PATH . 'views/notas_salida/print.php';
    }
}
?>