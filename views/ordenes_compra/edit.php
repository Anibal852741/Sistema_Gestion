<?php require_once 'views/header.php'; ?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Editar Orden de Compra</h1>
    <div class="card mb-4">
        <div class="card-body">
            <form action="index.php?controller=ordenCompra&action=edit&id=<?= $orden['id'] ?>" method="POST">
                <div class="mb-3">
                    <label class="form-label">Proveedor</label>
                    <select name="proveedor_id" class="form-select" required>
                        <?php foreach ($proveedores as $proveedor): ?>
                            <option value="<?= $proveedor['id'] ?>" <?= $orden['proveedor_id'] == $proveedor['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($proveedor['nombre']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Notas</label>
                    <textarea name="notas" class="form-control" rows="3"><?= htmlspecialchars($orden['notas']) ?></textarea>
                </div>
                <div class="card mb-3">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>Detalles de la Orden</div>
                            <button type="button" class="btn btn-primary btn-sm" onclick="agregarDetalle()">
                                <i class="bi bi-plus"></i> Agregar Producto
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="detalles">
                            <?php foreach ($detalles as $detalle): ?>
                                <div class="row mb-3">
                                    <div class="col-md-3">
                                        <label class="form-label">Producto</label>
                                        <select name="producto_id[]" class="form-select" required>
                                            <?php foreach ($productos as $producto): ?>
                                                <option value="<?= $producto['id'] ?>" <?= $detalle['producto_id'] == $producto['id'] ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars($producto['nombre']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Cajas</label>
                                        <input type="number" name="cajas[]" class="form-control" value="<?= $detalle['cajas'] ?>" required>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Peso</label>
                                        <input type="number" name="peso[]" class="form-control" value="<?= $detalle['peso'] ?>" required>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Precio Unitario</label>
                                        <input type="number" name="precio_unitario[]" class="form-control" step="0.01" value="<?= $detalle['precio_unitario'] ?>" required>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <div class="text-end">
                    <a href="index.php?controller=ordenCompra&action=index" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function agregarDetalle() {
    const detalles = document.getElementById('detalles');
    const detalle = document.createElement('div');
    detalle.classList.add('row', 'mb-3');
    detalle.innerHTML = `
        <div class="col-md-3">
            <label class="form-label">Producto</label>
            <select name="producto_id[]" class="form-select" required>
                <option value="">Seleccione un producto</option>
                <?php foreach ($productos as $producto): ?>
                    <option value="<?= $producto['id'] ?>">
                        <?= htmlspecialchars($producto['nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Cajas</label>
            <input type="number" name="cajas[]" class="form-control" required>
        </div>
        <div class="col-md-3">
            <label class="form-label">Peso</label>
            <input type="number" name="peso[]" class="form-control" required>
        </div>
        <div class="col-md-3">
            <label class="form-label">Precio Unitario</label>
            <input type="number" name="precio_unitario[]" class="form-control" step="0.01" required>
        </div>
    `;
    detalles.appendChild(detalle);
}
</script>

<?php require_once 'views/footer.php'; ?>