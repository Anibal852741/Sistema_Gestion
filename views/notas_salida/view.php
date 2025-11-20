<?php require_once ROOT_PATH . 'views/header.php'; ?>

<div class="container-fluid px-4">
    <div class="d-flex align-items-center mb-4">
        <a href="index.php?controller=notaSalida&action=index" class="btn btn-outline-secondary btn-sm me-3">
            <i class="bi bi-arrow-left"></i>
        </a>
        <h1 class="mb-0"><i class="bi bi-receipt"></i> Detalle de Nota de Salida</h1>
    </div>
    
    <div class="row">
        <div class="col-12">
            <!-- Header de la Nota -->
            <div class="card shadow-sm mb-3">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h5 class="mb-0">Nota N°: <?= htmlspecialchars($orden['numero_orden']) ?></h5>
                    <div class="btn-group">
                        <a href="index.php?controller=notaSalida&action=print&id=<?= $orden['id'] ?>" 
                           class="btn btn-light btn-sm" 
                           target="_blank">
                            <i class="bi bi-printer me-1"></i><span class="d-none d-sm-inline">Imprimir</span>
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <h6 class="text-muted"><i class="bi bi-people me-1"></i>Cliente</h6>
                            <p class="fw-bold mb-0"><?= htmlspecialchars($orden['cliente_nombre']) ?></p>
                        </div>
                        <div class="col-md-3 col-6">
                            <h6 class="text-muted"><i class="bi bi-calendar me-1"></i>Fecha</h6>
                            <p class="fw-bold mb-0"><?= date('d/m/Y', strtotime($orden['fecha_emision'])) ?></p>
                        </div>
                        <div class="col-md-3 col-6">
                            <h6 class="text-muted"><i class="bi bi-person me-1"></i>Usuario</h6>
                            <p class="fw-bold mb-0"><?= htmlspecialchars($orden['user_username']) ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Detalles de Productos -->
            <div class="card shadow-sm">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-box-seam me-2"></i>Productos</h5>
                </div>
                <div class="card-body p-0">
                    <!-- Desktop Table -->
                    <div class="table-responsive d-none d-md-block">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Producto</th>
                                    <th class="text-center">Cantidad</th>
                                    <th class="text-end">P. Unitario</th>
                                    <th class="text-end">Importe</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $total_general = 0;
                                $total_peso = 0;
                                if (isset($detalles) && is_array($detalles)):
                                    foreach ($detalles as $detalle):
                                        $total_general += $detalle['importe'];
                                        $total_peso += $detalle['peso'];
                                ?>
                                    <tr>
                                        <td>
                                            <span class="badge bg-secondary me-1"><?= htmlspecialchars($detalle['producto_codigo']) ?></span>
                                            <?= htmlspecialchars($detalle['producto_nombre']) ?>
                                        </td>
                                        <td class="text-center" style="white-space: normal; word-wrap: break-word;">
                                            <?= number_format($detalle['cajas'], 0) ?> Cajas
                                            <?php if ($detalle['peso'] > 0): ?>
                                                <br><small class="text-muted">(<?= number_format($detalle['peso'], 2) ?> kg)</small>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end" style="white-space: nowrap;">S/ <?= number_format($detalle['precio_unitario'], 2) ?></td>
                                        <td class="text-end fw-bold" style="white-space: nowrap;">S/ <?= number_format($detalle['importe'], 2) ?></td>
                                    </tr>
                                <?php endforeach; endif; ?>
                            </tbody>
                            <tfoot>
                                <?php if ($total_peso > 0): ?>
                                <tr class="table-light">
                                    <td colspan="3" class="text-end fw-bold">Total Peso</td>
                                    <td class="text-end fw-bold text-info fs-6"><?= number_format($total_peso, 2) ?> kg</td>
                                </tr>
                                <?php endif; ?>
                                <tr class="table-light">
                                    <td colspan="3" class="text-end fw-bold">Total General</td>
                                    <td class="text-end fw-bold text-success fs-5">S/ <?= number_format($total_general, 2) ?></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    
                    <!-- Mobile Cards -->
                    <div class="d-md-none p-3">
                        <?php
                        $total_general = 0;
                        $total_peso = 0;
                        if (isset($detalles) && is_array($detalles)):
                            foreach ($detalles as $detalle):
                                $total_general += $detalle['importe'];
                                $total_peso += $detalle['peso'];
                        ?>
                            <div class="mobile-card mb-3">
                                <div class="mobile-card-header">
                                    <span class="badge bg-secondary me-1"><?= htmlspecialchars($detalle['producto_codigo']) ?></span>
                                    <?= htmlspecialchars($detalle['producto_nombre']) ?>
                                </div>
                                <div class="mobile-card-body">
                                    <div class="mobile-card-row">
                                        <span class="mobile-card-label">Cantidad:</span>
                                        <span class="mobile-card-value" style="word-wrap: break-word;">
                                            <?= number_format($detalle['cajas'], 0) ?> Cajas
                                            <?php if ($detalle['peso'] > 0): ?>
                                                (<?= number_format($detalle['peso'], 2) ?> kg)
                                            <?php endif; ?>
                                        </span>
                                    </div>
                                    <div class="mobile-card-row">
                                        <span class="mobile-card-label">P. Unitario:</span>
                                        <span class="mobile-card-value">S/ <?= number_format($detalle['precio_unitario'], 2) ?></span>
                                    </div>
                                    <div class="mobile-card-row">
                                        <span class="mobile-card-label">Importe:</span>
                                        <span class="mobile-card-value fw-bold text-success">S/ <?= number_format($detalle['importe'], 2) ?></span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; endif; ?>
                        <?php if ($total_peso > 0): ?>
                        <div class="alert alert-info fw-bold text-center mb-2">
                            <i class="bi bi-box-seam me-2"></i>Total Peso: <?= number_format($total_peso, 2) ?> kg
                        </div>
                        <?php endif; ?>
                        <div class="alert alert-success fw-bold text-center">
                            <i class="bi bi-currency-dollar me-2"></i>Total General: S/ <?= number_format($total_general, 2) ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once ROOT_PATH . 'views/footer.php'; ?>