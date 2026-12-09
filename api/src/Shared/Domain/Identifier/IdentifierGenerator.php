<?php

declare(strict_types=1);

namespace App\Shared\Domain\Identifier;

interface IdentifierGenerator
{
    /**
     * Genere un identifiant unique, ordonne dans le temps.
     */
    public function generate(): string;
}
