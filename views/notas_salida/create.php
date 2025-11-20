<?php require_once ROOT_PATH . 'views/header.php'; ?>

<div class="container-fluid px-4">
    <div class="d-flex align-items-center mb-4">
        <a href="index.php?controller=notaSalida&action=index" class="btn btn-outline-secondary btn-sm me-3">
            <i class="bi bi-arrow-left"></i>
        </a>
        <h1 class="mb-0"><i class="bi bi-plus-circle"></i> Nueva Nota de Salida</h1>
    </div>

    <?php if (isset($_SESSION['error_message'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <?= $_SESSION['error_message'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['error_message']); ?>
    <?php endif; ?>
    
    <form action="index.php?controller=notaSalida&action=create" method="POST">
        <!-- Información del Cliente -->
        <div class="card shadow-sm mb-3">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-people me-2"></i>Información del Cliente</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-6">
                        <label class="form-label fw-bold"><i class="bi bi-person-badge me-1"></i>Seleccionar Cliente</label>
                        <select name="cliente_id" class="form-select" required>
                            <option value="">-- Seleccione un cliente --</option>
                            <?php if (isset($clientes) && is_array($clientes)): ?>
                                <?php foreach ($clientes as $cliente): ?>
                                    <option value="<?= $cliente['id'] ?>">
                                        <?= htmlspecialchars($cliente['nombre']) ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detalles de Productos -->
        <div class="card shadow-sm mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-box-seam me-2"></i>Productos de la Nota de Salida</h5>
                <button type="button" class="btn btn-success btn-sm" onclick="agregarDetalle()">
                    <i class="bi bi-plus-circle me-1"></i><span class="d-none d-sm-inline">Agregar </span>Producto
                </button>
            </div>
            <div class="card-body">
                <div id="detalles" class="d-flex flex-column gap-3">
                    <!-- Los detalles dinámicos se agregarán aquí -->
                </div>
                <div id="empty-message" class="text-center py-5 text-muted">
                    <i class="bi bi-cart-x fs-1 d-block mb-3"></i>
                    <p>No hay productos agregados. Haga clic en "Agregar Producto" para comenzar.</p>
                </div>
            </div>
        </div>

        <!-- Resumen de Totales -->
        <div class="card shadow-sm mb-3" id="resumen-card" style="display: none;">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="bi bi-calculator me-2"></i>Resumen de la Nota</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 mb-2">
                        <div class="d-flex justify-content-between">
                            <span class="fw-bold">Total Cajas:</span>
                            <span id="total-cajas" class="text-primary fw-bold">0</span>
                        </div>
                    </div>
                    <div class="col-md-4 mb-2">
                        <div class="d-flex justify-content-between">
                            <span class="fw-bold">Total Peso:</span>
                            <span id="total-peso" class="text-info fw-bold">0.00 kg</span>
                        </div>
                    </div>
                    <div class="col-md-4 mb-2">
                        <div class="d-flex justify-content-between">
                            <span class="fw-bold">Total General:</span>
                            <span id="total-general" class="text-success fw-bold fs-5">S/ 0.00</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Botones de Acción -->
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <a href="index.php?controller=notaSalida&action=index" class="btn btn-secondary">
                        <i class="bi bi-x-circle me-1"></i>Cancelar
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>Guardar Nota de Salida
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
const productosData = <?= json_encode($productos) ?>;
let detalleCounter = 0;

function agregarDetalle() {
    const detalles = document.getElementById('detalles');
    const emptyMessage = document.getElementById('empty-message');
    const detalle = document.createElement('div');
    detalle.classList.add('detalle-row', 'p-3', 'border', 'rounded', 'bg-light');
    detalle.setAttribute('data-id', detalleCounter);
    
    detalle.innerHTML = `
        <div class="row g-3">
            <div class="col-12 d-flex justify-content-between align-items-center mb-2">
                <h6 class="mb-0 text-primary"><i class="bi bi-box me-1"></i>Producto #${detalleCounter + 1}</h6>
                <button type="button" class="btn btn-sm btn-danger" onclick="eliminarDetalle(this)">
                    <i class="bi bi-trash"></i><span class="d-none d-sm-inline ms-1">Eliminar</span>
                </button>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Producto</label>
                <select name="producto_id[]" class="form-select producto-select" required onchange="togglePesoField(this); calcularTotales();">
                    <option value="">Seleccione un producto</option>
                    <?php if (isset($productos) && is_array($productos)): ?>
                        <?php foreach ($productos as $producto): ?>
                            <option value="<?= $producto['id'] ?>" data-unidad="<?= htmlspecialchars($producto['unidad_medida']) ?>">
                                <?= htmlspecialchars($producto['nombre']) ?> (<?= htmlspecialchars($producto['codigo_interno']) ?>)
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>
            <div class="col-md-2 col-6">
                <label class="form-label fw-bold">Cajas</label>
                <input type="number" name="cajas[]" class="form-control cajas-input" placeholder="0" required min="0" step="1" oninput="calcularTotales()">
            </div>
            <div class="col-md-2 col-6 peso-field" style="display: none;">
                <label class="form-label fw-bold">Peso (Kg)</label>
                <input type="number" name="peso[]" class="form-control peso-input" placeholder="0.00" step="0.01" min="0" oninput="calcularTotales()">
            </div>
            <div class="col-md-2 col-6">
                <label class="form-label fw-bold">Precio Unit.</label>
                <div class="input-group">
                    <span class="input-group-text">S/</span>
                    <input type="number" name="precio_unitario[]" class="form-control precio-input" placeholder="0.00" step="0.01" required min="0" oninput="calcularTotales()">
                </div>
            </div>
            <div class="col-12">
                <div class="alert alert-light mb-0 py-2">
                    <strong>Importe:</strong> <span class="importe-item text-success fw-bold">S/ 0.00</span>
                </div>
            </div>
        </div>
    `;
    
    // Insertar al principio en lugar de al final
    if (detalles.firstChild) {
        detalles.insertBefore(detalle, detalles.firstChild);
    } else {
        detalles.appendChild(detalle);
    }
    
    detalleCounter++;
    
    if (emptyMessage) {
        emptyMessage.style.display = 'none';
    }
    
    renumerarProductos();
}

function eliminarDetalle(button) {
    const detalleRow = button.closest('.detalle-row');
    detalleRow.remove();
    
    const detalles = document.getElementById('detalles');
    const emptyMessage = document.getElementById('empty-message');
    const resumenCard = document.getElementById('resumen-card');
    
    if (detalles.children.length === 0) {
        if (emptyMessage) emptyMessage.style.display = 'block';
        if (resumenCard) resumenCard.style.display = 'none';
    }
    
    renumerarProductos();
    calcularTotales();
}

function renumerarProductos() {
    document.querySelectorAll('.detalle-row').forEach((row, index) => {
        const header = row.querySelector('h6');
        if (header) {
            header.innerHTML = `<i class="bi bi-box me-1"></i>Producto #${index + 1}`;
        }
    });
}

function calcularTotales() {
    const detalles = document.getElementById('detalles');
    const resumenCard = document.getElementById('resumen-card');
    
    if (detalles.children.length === 0) {
        if (resumenCard) resumenCard.style.display = 'none';
        return;
    }
    
    let totalCajas = 0;
    let totalPeso = 0;
    let totalGeneral = 0;
    
    document.querySelectorAll('.detalle-row').forEach(row => {
        const productoSelect = row.querySelector('.producto-select');
        const cajasInput = row.querySelector('.cajas-input');
        const pesoInput = row.querySelector('.peso-input');
        const precioInput = row.querySelector('.precio-input');
        const importeSpan = row.querySelector('.importe-item');
        
        const cajas = parseFloat(cajasInput.value) || 0;
        const peso = parseFloat(pesoInput.value) || 0;
        const precio = parseFloat(precioInput.value) || 0;
        
        // Determinar unidad de medida
        const selectedOption = productoSelect.options[productoSelect.selectedIndex];
        const unidadMedida = selectedOption ? selectedOption.getAttribute('data-unidad') : '';
        
        // Calcular importe según unidad de medida
        let importe = 0;
        if (unidadMedida === 'Kg' && peso > 0) {
            importe = peso * precio;
        } else {
            importe = cajas * precio;
        }
        
        // Actualizar importe del item
        if (importeSpan) {
            importeSpan.textContent = 'S/ ' + importe.toFixed(2);
        }
        
        // Sumar a totales
        totalCajas += cajas;
        totalPeso += peso;
        totalGeneral += importe;
    });
    
    // Actualizar display de totales
    document.getElementById('total-cajas').textContent = totalCajas.toFixed(0);
    document.getElementById('total-peso').textContent = totalPeso.toFixed(2) + ' kg';
    document.getElementById('total-general').textContent = 'S/ ' + totalGeneral.toFixed(2);
    
    // Mostrar card de resumen
    if (resumenCard) {
        resumenCard.style.display = 'block';
    }
}

function togglePesoField(selectElement) {
    const row = selectElement.closest('.row');
    const pesoField = row.querySelector('.peso-field');
    const pesoInput = pesoField.querySelector('input');
    const selectedOption = selectElement.options[selectElement.selectedIndex];
    const unidadMedida = selectedOption.getAttribute('data-unidad');
    
    if (unidadMedida === 'Kg') {
        pesoField.style.display = 'block';
        pesoInput.required = true;
    } else {
        pesoField.style.display = 'none';
        pesoInput.required = false;
        pesoInput.value = '0';
    }
    
    calcularTotales();
}

// Agregar un detalle por defecto al cargar
document.addEventListener('DOMContentLoaded', function() {
    agregarDetalle();
    calcularTotales();
});
</script>

<style>
.detalle-row {
    transition: all 0.3s ease;
    animation: slideIn 0.3s ease;
}

@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.detalle-row:hover {
    box-shadow: 0 0.25rem 0.5rem rgba(0, 0, 0, 0.1);
}
</style>

<?php require_once ROOT_PATH . 'views/footer.php'; ?>