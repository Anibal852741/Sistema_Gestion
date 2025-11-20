<?php
require_once 'includes/database.php';
require_once 'models/Producto.php'; // Corrected path

class NotaSalida {
    private $db;
    private $producto;

    public function __construct() {
        $this->db = Database::getInstance();
        $this->producto = new Producto();
    }

    public function getAll() {
        $sql = "SELECT ov.*, c.nombre as cliente_nombre, u.username as user_username
                FROM notas_salida ov 
                INNER JOIN clientes c ON ov.cliente_id = c.id
                INNER JOIN users u ON ov.user_id = u.id
                ORDER BY ov.fecha_emision DESC";
        return $this->db->query($sql);
    }

    public function getById($id) {
        $sql = "SELECT ov.*, 
                       c.nombre as cliente_nombre,
                       c.ruc as cliente_ruc,
                       c.direccion as cliente_direccion,
                       c.telefono as cliente_telefono,
                       u.username as user_username
                FROM notas_salida ov 
                INNER JOIN clientes c ON ov.cliente_id = c.id
                INNER JOIN users u ON ov.user_id = u.id
                WHERE ov.id = ?";
        $result = $this->db->query($sql, [(int)$id]);
        return $result ? $result[0] : null;
    }

    public function getDetalles($notaSalidaId) {
        $sql = "SELECT ovd.*, 
                       pr.nombre as producto_nombre, 
                       pr.codigo_interno as producto_codigo,
                       pr.unidad_medida
                FROM nota_salida_detalle ovd 
                INNER JOIN productos pr ON ovd.producto_id = pr.id 
                WHERE ovd.nota_salida_id = ?";
        return $this->db->query($sql, [(int)$notaSalidaId]);
    }

    public function create($data) {
        $subtotal = 0;
        $notaSalidaId = null;

        // Obtener el último ID para generar el número de orden secuencial
        $lastIdResult = $this->db->query("SELECT MAX(id) as last_id FROM notas_salida");
        $lastId = $lastIdResult[0]['last_id'] ?? 0;
        $nextId = $lastId + 1;
        
        // Formatear el número de orden a NS-0000000001
        $numero_orden = 'NS-' . str_pad((string)$nextId, 10, '0', STR_PAD_LEFT);
        $cliente_id = (int)$data['cliente_id'];
        $user_id = $data['user_id'] ?? 0;

        // El IGV se guarda como 0 y el total inicial es 0.
        $sql = "INSERT INTO notas_salida (numero_orden, cliente_id, fecha_emision, subtotal, igv, total, estado, user_id) 
                VALUES (?, ?, NOW(), ?, ?, ?, ?, ?)";
        $params = [
            $numero_orden,
            $cliente_id,
            0, // subtotal
            0, // igv
            0, // total
            'Pendiente',
            $user_id
        ];
        $this->db->execute($sql, $params);
        $notaSalidaId = $this->db->lastInsertId();

        if ($notaSalidaId === false) {
            return false; // Error al insertar la nota de salida principal
        }

        $detailsAdded = false;
        // Comprobar si se enviaron detalles y si los arrays no están vacíos
        if (isset($data['producto_id']) && is_array($data['producto_id'])) {
            $count = count($data['producto_id']);
            for ($i = 0; $i < $count; $i++) {
                // Asegurarse de que todos los datos para este detalle existen
                if (isset($data['cajas'][$i], $data['peso'][$i], $data['precio_unitario'][$i])) {
                    $producto_id = (int)$data['producto_id'][$i];

                    // Verificar el estado del producto
                    $producto = $this->producto->getById($producto_id);
                    if (!$producto || $producto['estado'] === 'Inactivo') {
                        // Si el producto no existe o está inactivo, saltar este detalle
                        continue; 
                    }

                    $cajas = (float)$data['cajas'][$i];
                    $peso = (float)$data['peso'][$i];
                    $precio_unitario = (float)$data['precio_unitario'][$i];
                    
                    // Obtener la unidad de medida del producto
                    $unidad_medida = $producto['unidad_medida'] ?? 'Cajas';
                    
                    // Calcular importe según la unidad de medida
                    if ($unidad_medida === 'Kg') {
                        $importe = $peso * $precio_unitario; // peso * precio
                    } else {
                        $importe = $cajas * $precio_unitario; // cajas * precio
                    }
                    $subtotal += $importe;

                    $sql = "INSERT INTO nota_salida_detalle (nota_salida_id, producto_id, cajas, peso, precio_unitario, importe) 
                            VALUES (?, ?, ?, ?, ?, ?)";
                    $params = [
                        $notaSalidaId,
                        $producto_id,
                        $cajas,
                        $peso,
                        $precio_unitario,
                        $importe
                    ];
                    if ($this->db->execute($sql, $params) === false) {
                        error_log("Error al insertar detalle de nota de salida para nota ID: " . $notaSalidaId);
                        continue;
                    }
                    $detailsAdded = true;

                    // *** LÓGICA INVERSA: Disminuir el stock del producto ***
                    $sql = "UPDATE productos SET stock = stock - ? WHERE id = ?";
                    $params = [
                        $cajas,
                        $producto_id
                    ];
                    if ($this->db->execute($sql, $params) === false) {
                        error_log("Error al actualizar stock para producto ID: " . $producto_id);
                    }
                }
            }
        }

        // Si no se añadió ningún detalle válido, eliminar la nota de salida principal
        if (!$detailsAdded) {
            $this->delete($notaSalidaId); // Reutilizar el método delete para limpiar
            return false;
        }

        $sql = "UPDATE notas_salida SET subtotal = ?, total = ? WHERE id = ?";
        $params = [
            $subtotal,
            $subtotal, // Assuming total is subtotal + IGV, and IGV is 0 for now
            $notaSalidaId
        ];
        if ($this->db->execute($sql, $params) === false) {
            error_log("Error al actualizar subtotal/total para nota ID: " . $notaSalidaId);
        }

        return $notaSalidaId;
    }

    public function delete($id) {
        $sql = "DELETE FROM nota_salida_detalle WHERE nota_salida_id = ?";
        $this->db->execute($sql, [(int)$id]);

        $sql = "DELETE FROM notas_salida WHERE id = ?";
        $this->db->execute($sql, [(int)$id]);
    }
}
?>