<?php

declare(strict_types=1);

namespace App\Shared\Domain\Identifier;

use App\Shared\Domain\Exception\ResourceNotFound;

/**
 * Identifiant d'un mot, partage par les contextes Vocabulary et Speech.
 */
final readonly class WordIdentifier
{
    private function __construct(public string $value)
    {
    }

    public static function fromString(string $value): self
    {
        if ('' === $value || \strlen($value) > 36) {
            throw ResourceNotFound::word($value);
        }

        return new self($value);
    }

    public function equals(self $other): bool
    {
        return $this->value === $other->value;
    }
}
