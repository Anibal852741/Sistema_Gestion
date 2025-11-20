<?php require_once 'views/header.php'; ?>

<div class="container-fluid px-4">
    <h1 class="mt-4"><i class="bi bi-cart3"></i> Órdenes de Compra</h1>
    
    <div class="card mb-4">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="fw-bold"><i class="bi bi-table me-2"></i>Lista de Órdenes de Compra</div>
                <a href="index.php?controller=ordenCompra&action=create" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-circle me-1"></i><span class="d-none d-sm-inline">Nueva </span>Orden
                </a>
            </div>
        </div>
        <div class="card-body p-0">
            <!-- Desktop Table View -->
            <div class="table-responsive d-none d-md-block">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>N° Orden</th>
                            <th>Proveedor</th>
                            <th class="text-center">Fecha</th>
                            <th class="text-end">Total</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (isset($ordenes) && is_array($ordenes) && count($ordenes) > 0): ?>
                            <?php foreach ($ordenes as $orden): ?>
                                <tr>
                                    <td class="fw-bold text-primary"><?= htmlspecialchars($orden['numero_orden']) ?></td>
                                    <td><?= htmlspecialchars($orden['proveedor_nombre']) ?></td>
                                    <td class="text-center">
                                        <small><?= date('d/m/Y', strtotime($orden['fecha_emision'])) ?></small>
                                    </td>
                                    <td class="text-end fw-bold">S/ <?= number_format($orden['subtotal'] + $orden['igv'], 2) ?></td>
                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            <a href="index.php?controller=ordenCompra&action=view&id=<?= $orden['id'] ?>" 
                                               class="btn btn-sm btn-info" 
                                               title="Ver detalles">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="index.php?controller=ordenCompra&action=print&id=<?= $orden['id'] ?>" 
                                               class="btn btn-sm btn-secondary" 
                                               title="Imprimir" 
                                               target="_blank">
                                                <i class="bi bi-printer"></i>
                                            </a>
                                            <a href="index.php?controller=ordenCompra&action=delete&id=<?= $orden['id'] ?>" 
                                               class="btn btn-sm btn-danger" 
                                               onclick="return confirm('¿Está seguro de eliminar esta orden?')" 
                                               title="Eliminar">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                    No hay órdenes registradas
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Mobile Card View -->
            <div class="d-md-none p-3">
                <?php if (isset($ordenes) && is_array($ordenes) && count($ordenes) > 0): ?>
                    <?php foreach ($ordenes as $orden): ?>
                        <div class="mobile-card">
                            <div class="mobile-card-header d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="fw-bold text-primary"><?= htmlspecialchars($orden['numero_orden']) ?></div>
                                    <small class="text-muted"><?= date('d/m/Y', strtotime($orden['fecha_emision'])) ?></small>
                                </div>
                            </div>
                            <div class="mobile-card-body">
                                <div class="mobile-card-row">
                                    <span class="mobile-card-label"><i class="bi bi-shop me-1"></i>Proveedor:</span>
                                    <span class="mobile-card-value"><?= htmlspecialchars($orden['proveedor_nombre']) ?></span>
                                </div>
                                <div class="mobile-card-row">
                                    <span class="mobile-card-label"><i class="bi bi-cash me-1"></i>Total:</span>
                                    <span class="mobile-card-value fw-bold text-success">S/ <?= number_format($orden['subtotal'] + $orden['igv'], 2) ?></span>
                                </div>
                            </div>
                            <div class="mobile-card-actions">
                                <a href="index.php?controller=ordenCompra&action=view&id=<?= $orden['id'] ?>" class="btn btn-sm btn-info">
                                    <i class="bi bi-eye me-1"></i>Ver
                                </a>
                                <a href="index.php?controller=ordenCompra&action=print&id=<?= $orden['id'] ?>" class="btn btn-sm btn-secondary" target="_blank">
                                    <i class="bi bi-printer me-1"></i>Imprimir
                                </a>
                                <a href="index.php?controller=ordenCompra&action=delete&id=<?= $orden['id'] ?>" 
                                   class="btn btn-sm btn-danger" 
                                   onclick="return confirm('¿Está seguro?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                        <p>No hay órdenes registradas</p>
                        <a href="index.php?controller=ordenCompra&action=create" class="btn btn-primary">
                            <i class="bi bi-plus-circle me-1"></i>Crear primera orden
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once 'views/footer.php'; ?>