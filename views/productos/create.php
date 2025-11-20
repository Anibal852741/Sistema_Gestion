<?php require_once 'views/header.php'; ?>

<div class="container-fluid px-4">
    <div class="d-flex align-items-center mb-4">
        <a href="index.php?controller=producto&action=index" class="btn btn-outline-secondary btn-sm me-3">
            <i class="bi bi-arrow-left"></i>
        </a>
        <h1 class="mb-0"><i class="bi bi-plus-circle"></i> Nuevo Producto</h1>
    </div>
    
    <div class="row">
        <div class="col-lg-8 col-xl-6 mx-auto">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-box me-2"></i>Información del Producto</h5>
                </div>
                <div class="card-body">
                    <form action="index.php?controller=producto&action=store" method="POST">
                        <div class="mb-3">
                            <label class="form-label"><i class="bi bi-tag me-1"></i>Nombre del Producto</label>
                            <input type="text" name="nombre" class="form-control" placeholder="Ej: Papa Blanca" required autofocus>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label"><i class="bi bi-cash-stack me-1"></i>Precio Venta</label>
                                <div class="input-group">
                                    <span class="input-group-text">S/</span>
                                    <input type="number" name="precio_venta" class="form-control" step="0.01" placeholder="0.00" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label"><i class="bi bi-coin me-1"></i>Precio Costo</label>
                                <div class="input-group">
                                    <span class="input-group-text">S/</span>
                                    <input type="number" name="precio_costo" class="form-control" step="0.01" placeholder="0.00" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label"><i class="bi bi-rulers me-1"></i>Unidad de Medida</label>
                                <select name="unidad_medida" class="form-select" required>
                                    <option value="">Seleccione...</option>
                                    <option value="Cajas">Cajas</option>
                                    <option value="Costales">Costales</option>
                                    <option value="Kg">Kg</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label"><i class="bi bi-upc me-1"></i>Código Interno</label>
                                <input type="text" name="codigo_interno" class="form-control" placeholder="Ej: PROD001" required>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label"><i class="bi bi-boxes me-1"></i>Stock Inicial</label>
                                <input type="number" name="stock" class="form-control" value="0" min="0" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label"><i class="bi bi-toggle-on me-1"></i>Estado</label>
                                <select name="estado" class="form-select" required>
                                    <option value="Activo" selected>Activo</option>
                                    <option value="Inactivo">Inactivo</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                            <a href="index.php?controller=producto&action=index" class="btn btn-secondary">
                                <i class="bi bi-x-circle me-1"></i>Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-1"></i>Guardar Producto
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'views/footer.php'; ?>