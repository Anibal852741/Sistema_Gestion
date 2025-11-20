<?php require_once 'views/header.php'; ?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Proveedores</h1>
    <div class="card mb-4">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <div><i class="bi bi-table"></i> Lista de Proveedores</div>
                <a href="index.php?controller=proveedor&action=create" class="btn btn-primary btn-sm">Nuevo Proveedor</a>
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
                        <?php foreach ($proveedores as $proveedor): ?>
                            <tr>
                                <td><?= htmlspecialchars($proveedor['nombre']) ?></td>
                                <td><?= htmlspecialchars($proveedor['ruc']) ?></td>
                                <td><?= htmlspecialchars($proveedor['direccion']) ?></td>
                                <td><?= htmlspecialchars($proveedor['telefono']) ?></td>
                                <td><?= htmlspecialchars($proveedor['email']) ?></td>
                                <td>
                                    <span class="badge bg-<?= $proveedor['estado'] == 'Activo' ? 'success' : 'danger' ?>">
                                        <?= $proveedor['estado'] ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="index.php?controller=proveedor&action=edit&id=<?= $proveedor['id'] ?>" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="index.php?controller=proveedor&action=delete&id=<?= $proveedor['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Está seguro de eliminar este proveedor?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once 'views/footer.php'; ?>