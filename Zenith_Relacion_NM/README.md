# ZENITH – Relación muchos a muchos Profesional–Servicio

Módulo académico en PHP 8.x, MySQL, PDO y arquitectura MVC, basado en el SRS ZENITH V3.2 y en el reto de transferencia de la Guía de Aprendizaje 17.

## Relación elegida
**Profesionales N:M Servicios.** El SRS indica que los profesionales ofrecen servicios según su especialidad y que el administrador debe asignar servicios a profesionales (RF-09, identificado como RF-0G en la tabla del SRS). Un profesional puede ofrecer varios servicios y un servicio puede ser ofrecido por varios profesionales. La tabla pivote es `profesional_servicio`.

## Requisitos
- PHP 8.1 o superior con extensiones PDO y pdo_mysql.
- MySQL 8.x / MariaDB compatible con InnoDB.
- Servidor Apache/Nginx o servidor integrado de PHP.

## Instalación rápida (XAMPP)
1. Copie la carpeta `Zenith_Relacion_NM` dentro de `htdocs`.
2. Abra phpMyAdmin e importe `database/schema.sql` (crea `zenith_spa` y tablas).
3. Revise credenciales en `app/config/Database.php` o defina variables `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS`.
4. Inicie Apache y MySQL.
5. Abra `http://localhost/Zenith_Relacion_NM/public/`.

Desde la raíz del proyecto también puede ejecutar:
`php -S localhost:8000 -t public`
y abrir `http://localhost:8000`.

## Funcionalidades
- Registrar, listar, editar y eliminar profesionales.
- Asignar/desasignar múltiples servicios mediante checkboxes.
- Consultar la relación guardada y la fecha de asignación.
- Actualización de profesional y sincronización de la tabla pivote dentro de una transacción PDO.
- Clave primaria compuesta, claves foráneas con `ON DELETE CASCADE` y consultas preparadas.
- Validación de datos, escape HTML y token CSRF en formularios POST.

## Arquitectura
- `public/index.php`: punto de entrada y enrutamiento.
- `app/controllers/ProfesionalController.php`: valida solicitudes y coordina.
- `app/models/ProfesionalModel.php`: operaciones de profesionales y transacciones.
- `app/models/ServicioModel.php`: catálogo y consultas de asignaciones.
- `app/views/profesionales/index.php`: interfaz.
- `database/schema.sql`: estructura y datos de demostración.
- `uml/diagrama.puml`: diagrama de clases/asociación.

## Prueba sugerida
1. Ingrese a la página.
2. Registre un profesional con documento único y seleccione dos o más servicios.
3. Confirme que aparecen en el listado y en “Relaciones profesional–servicio”.
4. Edite el profesional, desmarque un servicio y marque otro. Verifique que la tabla pivote refleja exactamente la selección.
5. Elimine un profesional y confirme que sus relaciones desaparecen por cascada.

## Alcance y consideraciones
Este entregable implementa el módulo N:M solicitado, no toda la plataforma ZENITH. El SRS contempla autenticación y permisos por roles; en un despliegue integrado, las acciones de administración deben protegerse con el rol autorizado. Las notificaciones, agenda y citas no se implementan en este reto puntual. Los profesionales/servicios de demostración son datos ficticios para probar localmente.
