<?php
use App\Middleware\SessionGuard;

SessionGuard::protegerPorRol(['ADMIN', 'OPERADOR']);
?>
<section>
    <h2>Gestión de Usuarios (Acceso Restringido por Rol)</h2>
    <p>Módulo protegido mediante <code>SessionGuard::protegerPorRol(['ADMIN', 'OPERADOR'])</code>.</p>
</section>
