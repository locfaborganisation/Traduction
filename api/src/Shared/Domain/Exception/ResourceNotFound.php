<?php

declare(strict_types=1);

namespace App\Shared\Domain\Exception;

final class ResourceNotFound extends \DomainException
{
    public static function word(string $identifier): self
    {
        return new self(\sprintf('Mot introuvable : %s.', $identifier));
    }

    public static function audioFile(string $name): self
    {
        return new self(\sprintf('Fichier audio introuvable : %s.', $name));
    }
}
