<?php
require_once __DIR__ . '/../../includes/init.php';
require_once __DIR__ . '/../../includes/dompdf_config.php';

// Convertir logo a Base64
$logo_path = __DIR__ . '/../../assets/img/logo.png';
$logo_base64 = '';
if (file_exists($logo_path)) {
    $logo_data = file_get_contents($logo_path);
    $logo_base64 = 'data:image/png;base64,' . base64_encode($logo_data);
}

ob_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Orden de Compra - <?= htmlspecialchars($orden['numero_orden'] ?? 'N/A') ?></title>
    <style>
        @page {
            margin: 0;
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Courier New', monospace;
            font-size: 8px;
            color: #000;
            line-height: 1.2;
            padding: 3mm 2mm;
        }
        .text-center { 
            text-align: center;
        }
        .text-right { text-align: right; }
        .text-left { text-align: left; }
        .bold { font-weight: bold; }
        
        .divider {
            border-bottom: 1px dashed #000;
            margin: 1.5mm 0;
        }

        .logo {
            max-width: 28mm;
            height: auto;
            display: block;
            margin: 0 auto 2mm auto;
        }

        .company-name {
            font-size: 8px;
            font-weight: bold;
            margin-bottom: 0.5mm;
            text-align: center;
        }
        
        .company-info {
            font-size: 7px;
            line-height: 1.2;
            text-align: center;
        }
        
        .company-info div {
            margin-bottom: 0.3mm;
        }

        .doc-title {
            font-size: 10px;
            font-weight: bold;
            margin: 1.5mm 0;
            text-align: center;
        }
        
        .doc-info {
            font-size: 7px;
            line-height: 1.3;
        }
        
        .doc-info div {
            margin-bottom: 0.5mm;
        }

        .section-title {
            font-size: 8px;
            font-weight: bold;
            margin-bottom: 0.5mm;
        }
        
        .supplier-info {
            font-size: 7px;
            line-height: 1.2;
        }
        
        .supplier-info div {
            margin-bottom: 0.5mm;
        }

        .products-table {
            width: 100%;
            border-collapse: collapse;
            margin: 1.5mm 0;
            table-layout: fixed;
        }
        
        .products-table th {
            font-size: 7px;
            font-weight: bold;
            padding: 1mm 0;
            border-bottom: 1px solid #000;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        
        .products-table td {
            font-size: 7px;
            padding: 1mm 0;
            border-bottom: 1px dotted #ccc;
            vertical-align: top;
        }
        
        .products-table th:nth-child(1),
        .products-table td:nth-child(1) {
            width: 38%;
            text-align: left;
            padding-right: 2mm;
            word-wrap: break-word;
        }
        
        .products-table th:nth-child(2),
        .products-table td:nth-child(2) {
            width: 22%;
            text-align: center;
        }
        
        .products-table th:nth-child(3),
        .products-table td:nth-child(3) {
            width: 20%;
            text-align: right;
            padding-right: 1mm;
        }
        
        .products-table th:nth-child(4),
        .products-table td:nth-child(4) {
            width: 20%;
            text-align: right;
        }
        
        .peso-line {
            font-size: 6px;
            color: #666;
            font-weight: normal;
            display: block;
            margin-top: 0.3mm;
        }

        .total-row {
            border-top: 1px solid #000;
            border-bottom: none;
            font-weight: bold;
            font-size: 8px;
            padding: 1.5mm 0 !important;
        }

        .footer {
            text-align: center;
            font-size: 8px;
            margin-top: 4mm;
            padding-top: 2mm;
            border-top: 1px dashed #000;
        }
    </style>
</head>
<body>
    <!-- Logo -->
    <div class="text-center">
        <?php if ($logo_base64): ?>
            <img src="<?= $logo_base64 ?>" alt="Logo" class="logo">
        <?php endif; ?>
    </div>

    <!-- Información de la Empresa -->
    <div class="text-center">
        <div class="company-name">INVERSIONES FRIGOCHIN HERMANOS S.A.C</div>
        <div class="company-info">
            <div>RUC: 20609434555</div>
            <div>Asoc. 20 de Mayo Lt. 6 Mz. B</div>
            <div>Mercado Nery Garcia - Ayacucho</div>
            <div>Tel: 96/7030921</div>
        </div>
    </div>

    <div class="divider"></div>

    <!-- Título del Documento -->
    <div class="doc-title">ORDEN DE COMPRA</div>

    <!-- Información del Documento -->
    <div class="doc-info">
        <div><span class="bold">N°:</span><?= htmlspecialchars($orden['numero_orden']) ?></div>
        <div><span class="bold">Fecha:</span> <?= date('d/m/Y', strtotime($orden['fecha_emision'])) ?></div>
        <div><span class="bold">Hora:</span> <?= date('h:i:s a', strtotime($orden['fecha_emision'])) ?></div>
        <div><span class="bold">Usuario:</span> <?= htmlspecialchars($orden['user_username']) ?></div>
    </div>

    <div class="divider"></div>

    <!-- Información del Proveedor -->
    <div class="section-title">PROVEEDOR</div>
    <div class="supplier-info">
        <div><?= htmlspecialchars($orden['proveedor_nombre']) ?></div>
        <div><span class="bold">RUC:</span> <?= htmlspecialchars($orden['proveedor_ruc']) ?></div>
        <div><?= htmlspecialchars($orden['proveedor_direccion']) ?></div>
        <div><span class="bold">Tel:</span> <?= htmlspecialchars($orden['proveedor_telefono']) ?></div>
    </div>

    <div class="divider"></div>

    <!-- Tabla de Productos -->
    <table class="products-table">
        <thead>
            <tr>
                <th>Producto</th>
                <th>Cantidad</th>
                <th>P.Unit</th>
                <th>Importe</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $total_general = 0;
            $total_kilos = 0;
            if (isset($detalles) && is_array($detalles)):
                foreach ($detalles as $detalle):
                    $total_general += (float)$detalle['importe'];
                    $kilos = (float)$detalle['peso'];
                    $total_kilos += $kilos;
            ?>
                <tr>
                    <td><?= htmlspecialchars($detalle['producto_nombre']) ?></td>
                    <td class="text-center">
                        <?= number_format((float)$detalle['cajas'], 0) ?> Cajas
                        <?php if ($kilos > 0): ?>
                        <span class="peso-line">(<?= number_format($kilos, 2) ?> Kg)</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-right"><?= number_format((float)$detalle['precio_unitario'], 2) ?></td>
                    <td class="text-right"><?= number_format((float)$detalle['importe'], 2) ?></td>
                </tr>
            <?php endforeach; endif; ?>
            <?php if ($total_kilos > 0): ?>
            <tr style="border-top: 1px solid #000; font-weight: bold; font-size: 7px;">
                <td colspan="3" class="text-right">TOTAL PESO (KG)</td>
                <td class="text-right"><?= number_format($total_kilos, 2) ?>Kg</td>
            </tr>
            <?php endif; ?>
            <tr class="total-row">
                <td colspan="3" class="text-right">TOTAL</td>
                <td class="text-right">S/<?= number_format($total_general, 2) ?></td>
            </tr>
        </tbody>
    </table>

    <div class="divider"></div>

</body>
</html>
<?php
$html = ob_get_clean();

$dompdf = getDompdfInstanceForTicket();
$dompdf->loadHtml($html);
$dompdf->render();
$pdf_content = $dompdf->output();

header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="orden_compra_' . $orden['numero_orden'] . '.pdf"');
header('Content-Length: ' . strlen($pdf_content));
echo $pdf_content;
exit;
?>