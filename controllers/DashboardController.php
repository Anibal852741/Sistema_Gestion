<?php
require_once ROOT_PATH . 'includes/database.php';

class DashboardController {
    private $conn;

    public function __construct() {
        $this->conn = Database::getInstance();
    }

    public function index() {
        $topSellingProducts = $this->getTopSellingProductsByMonth();
        $overallTopSellingProduct = $this->getOverallTopSellingProduct();
        // Carga la vista principal del dashboard
        require ROOT_PATH . 'views/dashboard/index.php';
    }

    public function getTopSellingProductsByMonth() {
        $query = "
            SELECT
                p.nombre AS product_name,
                DATE_FORMAT(ns.fecha_emision, '%Y-%m') AS sale_month,
                SUM(nsd.cajas) AS total_boxes_sold
            FROM
                notas_salida ns
            JOIN
                nota_salida_detalle nsd ON ns.id = nsd.nota_salida_id
            JOIN
                productos p ON nsd.producto_id = p.id
            GROUP BY
                product_name, sale_month
            ORDER BY
                sale_month ASC, total_boxes_sold DESC;
        ";
        $result = $this->conn->query($query);
        return $result;
    }

    public function getOverallTopSellingProduct() {
        $query = "
            SELECT
                p.nombre AS product_name,
                SUM(nsd.cajas) AS total_boxes_sold
            FROM
                nota_salida_detalle nsd
            JOIN
                productos p ON nsd.producto_id = p.id
            GROUP BY
                p.nombre
            ORDER BY
                total_boxes_sold DESC
            LIMIT 5;
        ";
        $result = $this->conn->query($query);
        return $result;
    }
}