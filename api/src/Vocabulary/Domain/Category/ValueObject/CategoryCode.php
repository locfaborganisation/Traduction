<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Category\ValueObject;

final readonly class CategoryCode
{
    private const string PATTERN = '/^[A-Za-z0-9][A-Za-z0-9-]{0,39}$/';

    private function __construct(public string $value)
    {
    }

    public static function isValid(string $value): bool
    {
        return 1 === preg_match(self::PATTERN, $value);
    }

    public static function fromString(string $value): self
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(\sprintf('Code de categorie invalide : "%s".', $value));
        }

        return new self($value);
    }
}
