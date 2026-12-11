GUÍA DE APRENDIZAJE 13: LECTURA MULTIREGISTRO, ITERACIÓN DINÁMICA EN VISTAS Y DESINFECCIÓN DE DATOS EN MVC (PHP 8.x)
========================================================================================================================
Aprendiz: Juan Guerrero | Ficha: 3317878
Programa: Análisis y Desarrollo de Software (ADSO) - Código: 228118

Estructura implementada:
- index.php
- config/Database.php
- controllers/AuthController.php
- controllers/FormularioController.php
- controllers/UsuarioController.php
- Middleware/SessionGuard.php
- models/Conexion.php
- models/Enlaces.php
- models/UsuarioModel.php
- views/helpers.php
- views/template.php
- views/modules/dashboard.php
- views/modules/error404.php
- views/modules/login.php
- views/modules/nav.php
- views/modules/registro.php
- views/modules/usuarios.php
- sql/esquema_usuarios.sql
- docs/diagrama_actividades_usuarios.puml
- Guia13_MVC_PHP8_Documentacion_3317878.docx

Ejecución local:
1. Importe sql/esquema_usuarios.sql en MySQL / MariaDB.
2. Inicie el servidor integrado de PHP desde la carpeta proyecto_mvc:
   php -S 127.0.0.1:8000
3. Abra http://127.0.0.1:8000/index.php?action=usuarios en el navegador.
