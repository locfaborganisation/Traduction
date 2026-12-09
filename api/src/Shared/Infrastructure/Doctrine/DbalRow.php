<?php

declare(strict_types=1);

namespace App\Shared\Infrastructure\Doctrine;

/**
 * Lecture typee d'une ligne DBAL (les valeurs arrivent sous forme mixed).
 */
final readonly class DbalRow
{
    /**
     * @param array<string, mixed> $row
     */
    public static function string(array $row, string $key): string
    {
        $value = $row[$key] ?? null;
        if (!\is_string($value) && !\is_int($value)) {
            throw new \UnexpectedValueException(\sprintf('Colonne "%s" non textuelle.', $key));
        }

        return (string) $value;
    }

    /**
     * @param array<string, mixed> $row
     */
    public static function int(array $row, string $key): int
    {
        $value = $row[$key] ?? null;
        if (!\is_int($value) && !(\is_string($value) && is_numeric($value))) {
            throw new \UnexpectedValueException(\sprintf('Colonne "%s" non numerique.', $key));
        }

        return (int) $value;
    }
}
