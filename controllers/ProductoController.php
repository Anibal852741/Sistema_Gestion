<?php
require_once ROOT_PATH . 'models/Producto.php';

class ProductoController {
    private $producto;

    public function __construct() {
        $this->producto = new Producto();
    }

    public function index() {
        $productos = $this->producto->getAll();
        require ROOT_PATH . 'views/productos/index.php';
    }

    /**
     * Muestra el formulario para crear un nuevo producto.
     */
    public function create() {
        require ROOT_PATH . 'views/productos/create.php';
    }

    // Guarda el nuevo producto en la base de datos.
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nombre' => $_POST['nombre'],
                'precio_venta' => $_POST['precio_venta'],
                'precio_costo' => $_POST['precio_costo'],
                'unidad_medida' => $_POST['unidad_medida'],
                'codigo_interno' => $_POST['codigo_interno'],
                'estado' => $_POST['estado'],
                'stock' => $_POST['stock']
            ];

            $this->producto->create($data);
            header('Location: index.php?controller=producto&action=index');
        }
    }

    /**
     * Muestra el formulario para editar un producto existente.
     */
    public function edit($id = null) {
        if (!$id) {
            die("Error: ID no proporcionado.");
        }
        $producto = $this->producto->getById($id);
        if (!$producto) {
            die("Error: Producto no encontrado.");
        }
        require ROOT_PATH . 'views/productos/edit.php';
    }

    // Actualiza un producto existente en la base de datos.
    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nombre' => $_POST['nombre'],
                'precio_venta' => $_POST['precio_venta'],
                'precio_costo' => $_POST['precio_costo'],
                'unidad_medida' => $_POST['unidad_medida'],
                'codigo_interno' => $_POST['codigo_interno'],
                'estado' => $_POST['estado'],
                'stock' => $_POST['stock']
            ];

            $this->producto->update($id, $data);
            header('Location: index.php?controller=producto&action=index');
        }
    }

    public function delete($id) {
        $this->producto->delete($id);
        header('Location: index.php?controller=producto&action=index');
    }
}
?>