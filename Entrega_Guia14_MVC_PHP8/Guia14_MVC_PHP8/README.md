# Guía 14 - MVC con PHP 8.x

Implementación didáctica de actualización y borrado lógico de usuarios en PHP 8+ y MySQL.

## Requisitos
- PHP 8.1 o superior con extensión PDO MySQL.
- MySQL 8.x.
- Apache (XAMPP/WAMP) o servidor PHP integrado.

## Instalación
1. Copie la carpeta `Guia14_MVC_PHP8` dentro del directorio público de su servidor (por ejemplo `htdocs`).
2. En MySQL Workbench ejecute `database/usuarios.sql`.
3. Revise las credenciales de `app/config/database.php` o defina `DB_HOST`, `DB_NAME`, `DB_USER` y `DB_PASS`.
4. Inicie Apache y MySQL.
5. Abra `http://localhost/Guia14_MVC_PHP8/public/`.

## Estructura
- `public/index.php`: Front Controller y rutas.
- `app/models/UsuarioModel.php`: consultas PDO, lectura, actualización y Soft Delete.
- `app/controllers/UsuarioController.php`: validación y coordinación del flujo.
- `app/views/`: listado, edición y mensajes.
- `app/core/Security.php`: sesión, CSRF, escape HTML y validación del ID.
- `database/usuarios.sql`: creación de BD y tabla.

## Flujo de actualización
1. GET `?accion=editar&id=1`: valida el ID, consulta un usuario activo y precarga el formulario.
2. POST `?accion=actualizar`: recibe el ID en un campo oculto, valida CSRF y datos, y ejecuta UPDATE mediante sentencia preparada.

## Flujo de eliminación lógica
El formulario envía POST con ID y token CSRF. El modelo ejecuta `UPDATE usuarios SET activo = 0 ...`. El registro permanece en la base de datos, pero deja de aparecer en las consultas de usuarios activos.

## Seguridad aplicada
- Consultas preparadas y parámetros enlazados con PDO.
- Validación de identificadores enteros positivos.
- Token CSRF en formularios que modifican datos.
- Escape de salida con `htmlspecialchars`.
- Solo se consultan o modifican registros con `activo = 1`.
- Confirmación visual antes de solicitar el borrado lógico.

## Pruebas sugeridas
1. Listar usuarios activos.
2. Editar nombre y correo; verificar persistencia.
3. Enviar un ID inexistente o inválido.
4. Intentar enviar un formulario sin token CSRF.
5. Eliminar un usuario y confirmar que desaparece del listado.
6. Consultar directamente la tabla y comprobar que el registro conserva sus datos con `activo = 0`.

## Alcance
Es una base funcional de aprendizaje, no un sistema listo para producción. En un despliegue real deben añadirse autenticación, autorización por roles, configuración de secretos fuera del código, HTTPS, políticas de auditoría y controles adicionales de negocio.
