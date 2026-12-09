<?php

declare(strict_types=1);

namespace App\Speech\Domain\AudioClip\ValueObject;

final readonly class AudioClipIdentifier
{
    private function __construct(public string $value)
    {
    }

    public static function fromString(string $value): self
    {
        if ('' === $value || !ctype_alnum(str_replace('-', '', $value))) {
            throw new \InvalidArgumentException('Identifiant de clip invalide.');
        }

        return new self($value);
    }
}
