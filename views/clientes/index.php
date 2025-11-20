<?php require_once ROOT_PATH . 'views/header.php'; ?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Clientes</h1>
    <div class="card mb-4">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <div><i class="bi bi-table"></i> Lista de Clientes</div>
                <a href="index.php?controller=cliente&action=create" class="btn btn-primary btn-sm">Nuevo Cliente</a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>RUC</th>
                            <th>Dirección</th>
                            <th>Teléfono</th>
                            <th>Email</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (isset($clientes) && is_array($clientes)): ?>
                            <?php foreach ($clientes as $cliente): ?>
                                <tr>
                                    <td><?= htmlspecialchars($cliente['nombre']) ?></td>
                                    <td><?= htmlspecialchars($cliente['ruc']) ?></td>
                                    <td><?= htmlspecialchars($cliente['direccion']) ?></td>
                                    <td><?= htmlspecialchars($cliente['telefono']) ?></td>
                                    <td><?= htmlspecialchars($cliente['email']) ?></td>
                                    <td>
                                        <span class="badge bg-<?= $cliente['estado'] == 'Activo' ? 'success' : 'danger' ?>">
                                            <?= htmlspecialchars($cliente['estado']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="index.php?controller=cliente&action=edit&id=<?= $cliente['id'] ?>" class="btn btn-sm btn-warning">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="index.php?controller=cliente&action=delete&id=<?= $cliente['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Está seguro de eliminar este cliente?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once ROOT_PATH . 'views/footer.php'; ?>
