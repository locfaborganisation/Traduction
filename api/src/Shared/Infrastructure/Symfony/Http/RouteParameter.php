<?php

declare(strict_types=1);

namespace App\Shared\Infrastructure\Symfony\Http;

use Symfony\Component\HttpFoundation\Request;

final readonly class RouteParameter
{
    /**
     * Valeur textuelle d'un parametre de route ("" si absent).
     */
    public static function string(Request $request, string $name): string
    {
        $value = $request->attributes->get($name);

        return \is_string($value) ? $value : '';
    }
}
