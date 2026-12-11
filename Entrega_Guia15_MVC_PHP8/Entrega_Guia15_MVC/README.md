# Guía 15 – Refactorización MVC PHP 8.x
1. Configure PHP 8.1+ con PDO MySQL y ejecute database/schema.sql.
2. Configure DB_HOST, DB_NAME, DB_USER y DB_PASS.
3. Publique la carpeta y abra index.php.
## Cambios
- RouterController interpreta validarLogin, salir y borrar y delega a AuthController/UsuarioController.
- FormularioController solo carga plantilla y resuelve vistas.
- index.php ejecuta el router y después carga la plantilla.
- UsuarioModel implementa Soft Delete mediante UPDATE parametrizado.
## Integración
No se adjuntó el código fuente real de las guías anteriores. Por eso este paquete es una base demostrativa: conecte los métodos reales de login, listado y vistas en los puntos indicados. No sustituya la autenticación real por el marcador 501.
## Seguridad
La guía ilustra borrado por GET; para producción cambie a POST con token CSRF, autorización por rol y validación de sesión. Mantenga consultas preparadas y secretos fuera del repositorio.
