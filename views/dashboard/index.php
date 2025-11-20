<?php
require_once dirname(dirname(__DIR__)) . '/includes/init.php'; // This will define ROOT_PATH
require_once ROOT_PATH . 'includes/config.php'; // Ensure BASE_URL is available for header/footer if needed
require_once ROOT_PATH . 'includes/auth_check.php';

header('Location: ' . BASE_URL . 'index.php?controller=producto&action=index');
exit();
?>
<?php include ROOT_PATH . 'views/header.php'; ?>

<div class="container-fluid">
    <h1>Bienvenido al Dashboard</h1>
    <p>Aquí puedes gestionar tus clientes, productos, proveedores y órdenes.</p>
</div>

<?php include ROOT_PATH . 'views/footer.php'; ?> dir