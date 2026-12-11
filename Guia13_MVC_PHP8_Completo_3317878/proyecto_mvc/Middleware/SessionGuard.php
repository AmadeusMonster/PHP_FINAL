<?php

declare(strict_types=1);

namespace App\Middleware;

class SessionGuard
{
    public static function ensureStarted(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
    }
}
