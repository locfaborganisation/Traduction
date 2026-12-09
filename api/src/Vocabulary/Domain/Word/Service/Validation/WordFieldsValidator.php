<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Word\Service\Validation;

use App\Vocabulary\Domain\Category\ValueObject\CategoryCode;

/**
 * Regles de format communes a l'enregistrement et a la mise a jour d'un mot.
 */
final readonly class WordFieldsValidator
{
    private const int MAX_LENGTH = 255;

    /**
     * @return array<string, string> message par champ invalide
     */
    public function validate(string $french, string $phonetic, string $arabic, string $category): array
    {
        $errors = [];

        foreach (['french' => $french, 'phonetic' => $phonetic, 'arabic' => $arabic] as $field => $value) {
            if ('' === $value) {
                $errors[$field] = 'Ce champ est obligatoire.';
            } elseif (mb_strlen($value) > self::MAX_LENGTH) {
                $errors[$field] = \sprintf('%d caracteres maximum.', self::MAX_LENGTH);
            }
        }

        if (!CategoryCode::isValid($category)) {
            $errors['category'] = 'Code de categorie invalide.';
        }

        return $errors;
    }
}
