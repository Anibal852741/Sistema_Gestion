<?php
require_once ROOT_PATH . 'models/OrdenCompra.php';
require_once ROOT_PATH . 'models/Proveedor.php';
require_once ROOT_PATH . 'models/Producto.php';

class OrdenCompraController {
    private $ordenCompra;
    private $proveedor;
    private $producto;

    public function __construct() {
        $this->ordenCompra = new OrdenCompra();
        $this->proveedor = new Proveedor();
        $this->producto = new Producto();
    }

    public function index() {
        $ordenes = $this->ordenCompra->getAll();
        require ROOT_PATH . 'views/ordenes_compra/index.php';
    }

    public function view($id) {
        $orden = $this->ordenCompra->getById($id);
        $detalles = $this->ordenCompra->getDetalles($id);
        require ROOT_PATH . 'views/ordenes_compra/view.php';
    }

    /**
     * Muestra el formulario para crear una nueva orden de compra.
     */
    public function create() {
        $proveedores = $this->proveedor->getAll();
        $productos = $this->producto->getAll();
        require ROOT_PATH . 'views/ordenes_compra/create.php';
    }

    // Guarda la nueva orden de compra en la base de datos.
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Adjuntar el usuario autenticado al payload
            $_POST['user_id'] = $_SESSION['user_id'] ?? null;
            $ordenId = $this->ordenCompra->create($_POST);
            header('Location: index.php?controller=ordenCompra&action=index');
        }
    }

    public function delete($id) {
        $this->ordenCompra->delete($id);
        header('Location: index.php?controller=ordenCompra&action=index');
    }

    /**
     * Prepara los datos y muestra la vista de impresión para una orden de compra.
     */
    public function print($id) {
        if (!$id) {
            die("Error: ID de orden no proporcionado.");
        }
        $orden = $this->ordenCompra->getById($id);
        $detalles = $this->ordenCompra->getDetalles($id);

        require ROOT_PATH . 'views/ordenes_compra/print.php';
    }
}
?>