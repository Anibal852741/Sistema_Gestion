# Sistema de Gestión de Inventario
## INVERSIONES FRIGOCHIN HERMANOS S.A.C

Sistema web para gestión de inventario, órdenes de compra y notas de salida.

### Requisitos
- PHP 8.0+
- MySQL/MariaDB 5.7+
- Composer
- XAMPP o servidor web con PHP y MySQL

### Instalación

1. **Clonar/copiar el proyecto** en la carpeta htdocs de XAMPP

2. **Instalar dependencias**
```bash
composer install
```

3. **Configurar base de datos**
   - Crear base de datos MySQL
   - Editar `includes/config.php` con tus credenciales

4. **Importar base de datos**
   - Ejecutar el script SQL inicial (contactar administrador)

5. **Acceder al sistema**
   - URL: `http://localhost/Trabajo`
   - Usuario: `admin`
   - Contraseña: `admin`

### Estructura del Proyecto

```
Trabajo/
├── assets/          # CSS, imágenes
├── controllers/     # Controladores MVC
├── includes/        # Configuración y utilidades
├── models/          # Modelos de datos
├── vendor/          # Dependencias Composer
└── views/           # Vistas HTML/PHP
```

### Funcionalidades

- ✅ Gestión de productos
- ✅ Gestión de proveedores y clientes
- ✅ Órdenes de compra
- ✅ Notas de salida
- ✅ Generación de tickets PDF (formato térmico 80mm)
- ✅ Sistema de usuarios con roles
- ✅ Diseño responsive (móvil y desktop)

### Tecnologías

- **Backend**: PHP 8.2
- **Base de datos**: MySQL/MariaDB
- **Frontend**: Bootstrap 5.3.2, Bootstrap Icons
- **PDF**: dompdf 2.0

### Soporte

Para soporte técnico, contactar al administrador del sistema.
