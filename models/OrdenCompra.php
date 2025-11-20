<?php
require_once 'includes/database.php';

class OrdenCompra {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAll() {
        $sql = "SELECT oc.*, p.nombre as proveedor_nombre, u.username as user_username
            FROM ordenes_compra oc 
            INNER JOIN proveedores p ON oc.proveedor_id = p.id
            LEFT JOIN users u ON oc.user_id = u.id
            ORDER BY oc.fecha_emision DESC";
        return $this->db->query($sql);
    }

    public function getById($id) {
         $sql = "SELECT oc.*,
                       p.nombre as proveedor_nombre,
                       p.ruc as proveedor_ruc,
                       p.direccion as proveedor_direccion,
                       p.telefono as proveedor_telefono,
                       oc.numero_orden,
                       u.username as user_username
                   FROM ordenes_compra oc
                   INNER JOIN proveedores p ON oc.proveedor_id = p.id
                   LEFT JOIN users u ON oc.user_id = u.id
                   WHERE oc.id = ?";
        $result = $this->db->query($sql, [(int)$id]);
        return $result ? $result[0] : null;
    }

    public function getDetalles($ordenId) {
        $sql = "SELECT od.*, 
                       pr.nombre as producto_nombre, 
                       pr.codigo_interno as producto_codigo,
                       pr.unidad_medida, 
                       (od.importe / od.precio_unitario) as cantidad
                FROM orden_detalle od 
                INNER JOIN productos pr ON od.producto_id = pr.id 
                WHERE od.orden_id = ?";
        return $this->db->query($sql, [(int)$ordenId]);
    }

    public function create($data) {
        $subtotal = 0;
        $ordenId = null;

        // Obtener el último ID para generar el número de orden secuencial
        $lastIdResult = $this->db->query("SELECT MAX(id) as last_id FROM ordenes_compra");
        $lastId = $lastIdResult[0]['last_id'] ?? 0;
        $nextId = $lastId + 1;
        
        // Formatear el número de orden a OC-0000000001
        $numero_orden = 'OC-' . str_pad((string)$nextId, 10, '0', STR_PAD_LEFT);
        $proveedor_id = (int)$data['proveedor_id'];

        // El IGV se guarda como 0 y el total inicial es 0.
        $sql = "INSERT INTO ordenes_compra (numero_orden, proveedor_id, user_id, fecha_emision, subtotal, igv, total, estado) 
                VALUES (?, ?, ?, NOW(), ?, ?, ?, ?)";
        $params = [
            $numero_orden,
            $proveedor_id,
            isset($data['user_id']) ? (int)$data['user_id'] : null,
            0, // subtotal
            0, // igv
            0, // total
            'Pendiente'
        ];
        $this->db->execute($sql, $params);
        $ordenId = $this->db->lastInsertId();

        // Comprobar si se enviaron detalles y si los arrays no están vacíos
        if (isset($data['producto_id']) && is_array($data['producto_id'])) {
            $count = count($data['producto_id']);
            for ($i = 0; $i < $count; $i++) {
                // Asegurarse de que todos los datos para este detalle existen
                if (isset($data['cajas'][$i], $data['peso'][$i], $data['precio_unitario'][$i])) {
                    $producto_id = (int)$data['producto_id'][$i];
                    $cajas = (float)$data['cajas'][$i];
                    $peso = (float)$data['peso'][$i];
                    $precio_unitario = (float)$data['precio_unitario'][$i];
                    
                    // Obtener el producto para verificar su unidad de medida
                    $sqlProducto = "SELECT unidad_medida FROM productos WHERE id = ?";
                    $productoInfo = $this->db->query($sqlProducto, [$producto_id]);
                    $unidad_medida = $productoInfo[0]['unidad_medida'] ?? 'Cajas';
                    
                    // Calcular importe según la unidad de medida
                    if ($unidad_medida === 'Kg') {
                        $importe = $peso * $precio_unitario; // peso * precio
                    } else {
                        $importe = $cajas * $precio_unitario; // cajas * precio
                    }
                    $subtotal += $importe;

                    $sql = "INSERT INTO orden_detalle (orden_id, producto_id, cajas, peso, precio_unitario, importe) 
                            VALUES (?, ?, ?, ?, ?, ?)";
                    $params = [
                        $ordenId,
                        $producto_id,
                        $cajas,
                        $peso,
                        $precio_unitario,
                        $importe
                    ];
                    $this->db->execute($sql, $params);

                    // Actualizar el stock del producto
                    $sql = "UPDATE productos SET stock = stock + ? WHERE id = ?";
                    $params = [
                        $cajas,
                        $producto_id
                    ];
                    $this->db->execute($sql, $params);
                }
            }
        }

        $sql = "UPDATE ordenes_compra SET subtotal = ?, total = ? WHERE id = ?";
        $params = [
            $subtotal,
            $subtotal, // Assuming total is subtotal + IGV, and IGV is 0 for now
            $ordenId
        ];
        $this->db->execute($sql, $params);

        return $ordenId;
    }

    public function update($id, $data) {
        $sql = "UPDATE ordenes_compra SET 
                proveedor_id = ?,
                fecha_entrega = ?, 
                subtotal = ?,
                igv = ?,
                total = ?,
                estado = ?
                WHERE id = ?";
        $params = [
            (int)$data['proveedor_id'],
            $data['fecha_entrega'],
            (float)$data['subtotal'],
            0, // igv
            (float)$data['subtotal'], // total
            $data['estado'],
            (int)$id
        ];
        $this->db->execute($sql, $params);

        $sql = "DELETE FROM orden_detalle WHERE orden_id = ?";
        $this->db->execute($sql, [(int)$id]);

        foreach ($data['detalles'] as $detalle) {
            $sql = "INSERT INTO orden_detalle (orden_id, producto_id, cantidad, cajas, unidades_por_caja, precio_unitario, subtotal) 
                    VALUES (?, ?, ?, ?, ?, ?, ?)";
            $params = [
                (int)$id,
                (int)$detalle['producto_id'],
                (float)$detalle['cantidad'],
                (float)$detalle['cajas'],
                (int)$detalle['unidades_por_caja'],
                (float)$detalle['precio_unitario'],
                (float)$detalle['subtotal']
            ];
            $this->db->execute($sql, $params);
        }
    }

    public function delete($id) {
        $sql = "DELETE FROM orden_detalle WHERE orden_id = ?";
        $this->db->execute($sql, [(int)$id]);

        $sql = "DELETE FROM ordenes_compra WHERE id = ?";
        $this->db->execute($sql, [(int)$id]);
    }
}
?>