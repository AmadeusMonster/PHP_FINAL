<?php

declare(strict_types=1);

namespace Views;

/**
 * Escapa cadenas HTML y previene ataques XSS (Cross-Site Scripting).
 */
function e(?string $value): string
{
    if ($value === null) {
        return '';
    }

    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
