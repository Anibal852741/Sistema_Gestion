<?php require_once ROOT_PATH . 'views/header.php'; ?>

<div class="container-fluid px-4">
    <h1 class="mt-4"><i class="bi bi-box"></i> Productos</h1>
    
    <div class="card mb-4">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="fw-bold"><i class="bi bi-table me-2"></i>Lista de Productos</div>
                <a href="index.php?controller=producto&action=create" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-circle me-1"></i><span class="d-none d-sm-inline">Nuevo </span>Producto
                </a>
            </div>
        </div>
        <div class="card-body p-0">
            <!-- Desktop Table View -->
            <div class="table-responsive d-none d-md-block">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Nombre</th>
                            <th class="text-end">P. Venta</th>
                            <th class="text-end">P. Costo</th>
                            <th class="text-center">Stock</th>
                            <th class="text-center">Unidad</th>
                            <th class="text-center">Estado</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (isset($productos) && is_array($productos) && count($productos) > 0): ?>
                            <?php foreach ($productos as $producto): ?>
                                <tr>
                                    <td class="fw-bold text-primary"><?= htmlspecialchars($producto['codigo_interno']) ?></td>
                                    <td><?= htmlspecialchars($producto['nombre']) ?></td>
                                    <td class="text-end">S/ <?= number_format($producto['precio_venta'] ?? 0, 2) ?></td>
                                    <td class="text-end">S/ <?= number_format($producto['precio_costo'] ?? 0, 2) ?></td>
                                    <td class="text-center">
                                        <span class="badge bg-<?= $producto['stock'] > 0 ? 'success' : 'danger' ?>">
                                            <?= htmlspecialchars($producto['stock']) ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <small class="text-muted"><?= htmlspecialchars($producto['unidad_medida']) ?></small>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-<?= $producto['estado'] == 'Activo' ? 'success' : 'secondary' ?>">
                                            <?= htmlspecialchars($producto['estado']) ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            <a href="index.php?controller=producto&action=edit&id=<?= $producto['id'] ?>" 
                                               class="btn btn-sm btn-warning" 
                                               title="Editar">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="index.php?controller=producto&action=delete&id=<?= $producto['id'] ?>" 
                                               class="btn btn-sm btn-danger" 
                                               onclick="return confirm('¿Está seguro de eliminar este producto?')" 
                                               title="Eliminar">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">
                                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                    No hay productos registrados
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Mobile Card View -->
            <div class="d-md-none p-3">
                <?php if (isset($productos) && is_array($productos) && count($productos) > 0): ?>
                    <?php foreach ($productos as $producto): ?>
                        <div class="mobile-card">
                            <div class="mobile-card-header d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="fw-bold"><?= htmlspecialchars($producto['nombre']) ?></div>
                                    <small class="text-muted">Código: <?= htmlspecialchars($producto['codigo_interno']) ?></small>
                                </div>
                                <span class="badge bg-<?= $producto['estado'] == 'Activo' ? 'success' : 'secondary' ?>">
                                    <?= htmlspecialchars($producto['estado']) ?>
                                </span>
                            </div>
                            <div class="mobile-card-body">
                                <div class="mobile-card-row">
                                    <span class="mobile-card-label">Precio Venta:</span>
                                    <span class="mobile-card-value fw-bold text-success">S/ <?= number_format($producto['precio_venta'] ?? 0, 2) ?></span>
                                </div>
                                <div class="mobile-card-row">
                                    <span class="mobile-card-label">Precio Costo:</span>
                                    <span class="mobile-card-value fw-bold text-danger">S/ <?= number_format($producto['precio_costo'] ?? 0, 2) ?></span>
                                </div>
                                <div class="mobile-card-row">
                                    <span class="mobile-card-label">Stock:</span>
                                    <span class="mobile-card-value">
                                        <span class="badge bg-<?= $producto['stock'] > 0 ? 'success' : 'danger' ?>">
                                            <?= htmlspecialchars($producto['stock']) ?> <?= htmlspecialchars($producto['unidad_medida']) ?>
                                        </span>
                                    </span>
                                </div>
                            </div>
                            <div class="mobile-card-actions">
                                <a href="index.php?controller=producto&action=edit&id=<?= $producto['id'] ?>" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil me-1"></i>Editar
                                </a>
                                <a href="index.php?controller=producto&action=delete&id=<?= $producto['id'] ?>" 
                                   class="btn btn-sm btn-danger" 
                                   onclick="return confirm('¿Está seguro de eliminar este producto?')">
                                    <i class="bi bi-trash me-1"></i>Eliminar
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                        <p>No hay productos registrados</p>
                        <a href="index.php?controller=producto&action=create" class="btn btn-primary">
                            <i class="bi bi-plus-circle me-1"></i>Crear primer producto
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once ROOT_PATH . 'views/footer.php'; ?>
