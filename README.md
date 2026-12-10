# SISTEMA_VENTAS_UNINORTE_TM

Sistema de Punto de Venta construido con HTML, CSS, JavaScript, PHP (PDO) y MySQL, con arquitectura **MVC** y el template administrativo **Bracket**.

## Módulos

| Módulo | Descripción |
|---|---|
| **Login** | Inicio de sesión con `password_verify()`, sesiones PHP y cierre de sesión. Solo entran usuarios activos (`est = 1`). |
| **Dashboard** | Tarjetas con productos activos, inactivos y totales (consultas SQL), usuario conectado y menú de navegación. |
| **Usuarios** | CRUD con listado, búsqueda en vivo, registro y edición en modal, contraseña con `password_hash()` y eliminación lógica (`est = 0` + `fech_elim`). |
| **Productos** | CRUD con listado, registro y edición en modal y eliminación lógica. |

## Estructura (MVC)

```
config/       conexion.php (PDO), auth.php (sesiones y guardas), config.example.php
model/        Producto.php, Usuario.php
controller/   producto.php, usuario.php, login.php, dashboard.php
view/         Login, HOME (dashboard), MntProducto, MntUsuario
              MainHeader, MainMenu, MainJs (partes comunes del template Bracket)
public/       Template Bracket (css, js, lib, img) + js/app.js
database/     01_estructura.sql, 02_datos_ejemplo.sql
```

## Instalación local (XAMPP / WAMP)

1. Copiar la carpeta del proyecto en `htdocs` (XAMPP) o `www` (WAMP).
2. En phpMyAdmin crear la base de datos `ventas` e importar `database/01_estructura.sql`.
   (Opcional: `database/02_datos_ejemplo.sql` carga productos de ejemplo.)
3. Copiar `config/config.example.php` como `config/config.php` y ajustar los datos si hace falta
   (por defecto: `localhost`, base `ventas`, usuario `root`, sin contraseña).
4. Abrir `http://localhost/SISTEMA_VENTAS_UNINORTE_TM/`.

### Primer usuario

El Login solo acepta usuarios creados desde el módulo de usuarios. Mientras la tabla `tm_usuario` no tenga ningún usuario activo, la pantalla **Usuarios** se puede abrir sin iniciar sesión (solo ese módulo) para registrar el primero. En cuanto existe un usuario, todo el sistema queda protegido.

## Despliegue en un hosting gratuito (ejemplo: InfinityFree)

1. Crear la cuenta de hosting y una cuenta de alojamiento gratuita (subdominio incluido).
2. En el panel: **MySQL Databases** → crear una base de datos. Anotar el *host*, el *nombre completo* de la base, el *usuario* y la *contraseña* (el nombre lleva un prefijo).
3. Abrir **phpMyAdmin** de esa base → pestaña **Importar** → subir `database/01_estructura.sql`.
   Para llevar también tus productos, exporta tu base local desde phpMyAdmin (estructura y datos) e impórtala en lugar de ese archivo.
4. Subir **todos los archivos del proyecto** a la carpeta `htdocs` (FTP con FileZilla o el administrador de archivos), respetando las carpetas.
5. En `htdocs/config/` dejar un `config.php` con los datos del hosting (host, base, usuario, contraseña) y `APP_DEBUG` en `false`.
6. Entrar a la URL pública, registrar el usuario de prueba desde **Usuarios** e iniciar sesión.
7. Verificar desde la URL pública: usuarios (alta, listado, edición, búsqueda, baja), login/logout, páginas internas protegidas, dashboard y productos.

> `config/config.php` está en el `.gitignore`: no se sube a GitHub, así no se publican las credenciales de la base de datos.

## Hoja de entrega

QR 1 (URL pública del sistema), QR 2 (repositorio), credenciales del usuario de prueba (nombre, usuario y contraseña, creado desde el módulo de usuarios) y nombre y apellido del alumno.
