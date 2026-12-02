# Sistema de Gestión Comercial

Aplicación académica en PHP + MySQL que ejemplifica reutilización de código y componentes para cinco entidades: usuarios, clientes, proveedores, categorías y productos.

## Requisitos
- XAMPP (Apache y MySQL).
- PHP 8.0 o superior recomendado.
- MySQL/MariaDB.
- Navegador web.

## Instalación
1. Descomprime la carpeta `sistema_gestion_comercial` dentro de `C:\xampp\htdocs\`.
2. Abre XAMPP e inicia **Apache** y **MySQL**.
3. Entra a `http://localhost/phpmyadmin`.
4. Selecciona **Importar**, elige `database/gestion_comercial.sql` y ejecuta la importación.
5. Revisa `config/database.php`. En XAMPP estándar el usuario suele ser `root` y la contraseña queda vacía. Cambia esos datos si tu instalación usa otra contraseña.
6. Abre `http://localhost/sistema_gestion_comercial/`.

## Funcionalidades
- CRUD (crear, leer, actualizar y eliminar) de las cinco entidades.
- Búsqueda por texto en cada módulo.
- Relaciones de productos con categorías y proveedores.
- Contraseñas de usuarios almacenadas con `password_hash`.
- Consultas preparadas PDO, escape de salida y token CSRF en formularios.

## Reutilización de código
- `includes/form.php`: un único formulario dinámico para los cinco módulos.
- `includes/table.php`: una única tabla dinámica para mostrar y gestionar registros.
- `includes/entity_config.php`: declara campos, tipos, columnas y búsquedas de cada entidad.
- `modulo.php`: controlador CRUD compartido que ejecuta las operaciones según la configuración.
- `config/database.php`: conexión PDO compartida.

Para agregar otra entidad, se amplía la configuración y se crea su tabla; no es necesario duplicar el formulario ni la tabla.

## Datos de demostración
La importación agrega registros iniciales. Usuario de ejemplo: `admin@demo.com`. La contraseña inicial del ejemplo es `password`. **Este proyecto no implementa inicio de sesión**; el módulo Usuarios es un CRUD de demostración. Cambia o elimina los datos de prueba antes de usarlo fuera de un entorno académico.

## Solución de problemas
- Si aparece error de conexión, confirma que MySQL esté iniciado y revisa usuario/contraseña en `config/database.php`.
- Si la página no abre, confirma que la carpeta esté dentro de `htdocs` y que Apache esté iniciado.
- Si no aparecen las tablas, vuelve a importar el archivo SQL en phpMyAdmin.
