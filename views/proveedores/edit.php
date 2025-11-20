<?php require_once 'views/header.php'; ?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Editar Proveedor</h1>
    <div class="card mb-4">
        <div class="card-body">
            <form action="index.php?controller=proveedor&action=edit&id=<?= $proveedor['id'] ?>" method="POST">
                <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre</label>
                    <input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($proveedor['nombre']) ?>" required>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="ruc" class="form-label">RUC</label>
                        <input type="text" name="ruc" class="form-control" value="<?= htmlspecialchars($proveedor['ruc']) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label for="telefono" class="form-label">Teléfono</label>
                        <input type="text" name="telefono" class="form-control" value="<?= htmlspecialchars($proveedor['telefono']) ?>">
                    </div>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($proveedor['email']) ?>">
                </div>
                <div class="mb-3">
                    <label for="direccion" class="form-label">Dirección</label>
                    <textarea name="direccion" class="form-control" rows="3"><?= htmlspecialchars($proveedor['direccion']) ?></textarea>
                </div>
                <div class="mb-3">
                    <label for="estado" class="form-label">Estado</label>
                    <select name="estado" class="form-select" required>
                        <option value="Activo" <?= $proveedor['estado'] == 'Activo' ? 'selected' : '' ?>>Activo</option>
                        <option value="Inactivo" <?= $proveedor['estado'] == 'Inactivo' ? 'selected' : '' ?>>Inactivo</option>
                    </select>
                </div>
                <div class="text-end">
                    <a href="index.php?controller=proveedor&action=index" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once 'views/footer.php'; ?>