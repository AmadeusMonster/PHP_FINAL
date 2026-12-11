<?php

declare(strict_types=1);

namespace App\Models;

class Enlaces
{
    private const ALLOWED_MODULES = [
        'dashboard',
        'login',
        'registro',
        'usuarios',
    ];

    public static function enlacesPaginasModel(?string $enlace): string
    {
        $slug = strtolower(trim((string) ($enlace ?? 'dashboard')));

        if (in_array($slug, self::ALLOWED_MODULES, true)) {
            return 'views/modules/' . $slug . '.php';
        }

        return 'views/modules/error404.php';
    }
}
