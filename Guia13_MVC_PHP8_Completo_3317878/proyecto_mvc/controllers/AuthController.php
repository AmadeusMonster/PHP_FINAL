<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Middleware\SessionGuard;

class AuthController
{
    public function iniciarSesion(): void
    {
        SessionGuard::ensureStarted();
    }
}
