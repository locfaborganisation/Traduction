<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Category\ValueObject;

/**
 * Libelle lisible d'une categorie, calcule a partir de son code (nom du fichier d'import) :
 * "mots1" -> "Mots 1", "verbA-I" -> "Verbes A-I", "d-m-y" -> "Jours, mois, annees".
 */
final readonly class CategoryLabel
{
    private const array STEMS = [
        'mots' => 'Mots',
        'expr' => 'Expressions',
        'compar' => 'Comparatifs',
        'interrog' => 'Interrogatifs',
        'son' => 'Sons',
        'd-m-y' => 'Jours, mois, années',
    ];

    private function __construct(public string $value)
    {
    }

    public static function forCode(CategoryCode $code): self
    {
        $raw = $code->value;

        if (1 === preg_match('/^verb([A-Za-z]-[A-Za-z])$/', $raw, $verbRange)) {
            return new self('Verbes '.strtoupper($verbRange[1]));
        }

        if (1 === preg_match('/^(\D+?)(\d*)$/', $raw, $parts)) {
            $stem = self::STEMS[$parts[1]] ?? ucfirst($parts[1]);

            return new self('' === $parts[2] ? $stem : $stem.' '.$parts[2]);
        }

        return new self(ucfirst($raw));
    }
}
