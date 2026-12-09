<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Word\UseCase\List;

use App\Shared\Domain\Exception\ValidationFailed;
use App\Vocabulary\Domain\Category\ValueObject\CategoryCode;
use App\Vocabulary\Domain\Word\ValueObject\AudioPresence;

final readonly class WordListRequestValidator
{
    public const int MAX_PER_PAGE = 200;

    /**
     * @throws ValidationFailed
     */
    public function validate(WordListRequest $request): void
    {
        $errors = [];

        if ('' !== $request->category && !CategoryCode::isValid($request->category)) {
            $errors['category'] = 'Code de categorie invalide.';
        }

        if (null === AudioPresence::tryFrom($request->hasAudio)) {
            $errors['hasAudio'] = 'Valeurs acceptees : true ou false.';
        }

        if (!ctype_digit($request->page) || (int) $request->page < 1) {
            $errors['page'] = 'Entier superieur ou egal a 1 attendu.';
        }

        if (!ctype_digit($request->perPage) || (int) $request->perPage < 1 || (int) $request->perPage > self::MAX_PER_PAGE) {
            $errors['perPage'] = \sprintf('Entier entre 1 et %d attendu.', self::MAX_PER_PAGE);
        }

        if ([] !== $errors) {
            throw new ValidationFailed($errors);
        }
    }
}
