<?php

declare(strict_types=1);

namespace App\Shared\Domain\Exception;

final class ValidationFailed extends \DomainException
{
    /**
     * @param array<string, string> $errors message par champ
     */
    public function __construct(public readonly array $errors)
    {
        parent::__construct('Donnees invalides.');
    }
}
