<?php

declare(strict_types=1);

namespace App\Speech\Domain\AudioClip\UseCase\GenerateMissing;

use App\Shared\Domain\Exception\ValidationFailed;
use App\Speech\Domain\Voice\ValueObject\Voice;

final readonly class ClipGenerateMissingRequestValidator
{
    public const int MAX_LIMIT = 100;

    /**
     * @throws ValidationFailed
     */
    public function validate(ClipGenerateMissingRequest $request): void
    {
        $errors = [];

        if (null === Voice::tryFrom($request->voice)) {
            $errors['voice'] = 'Voix inconnue.';
        }

        if ($request->limit < 1 || $request->limit > self::MAX_LIMIT) {
            $errors['limit'] = \sprintf('Entier entre 1 et %d attendu.', self::MAX_LIMIT);
        }

        if ([] !== $errors) {
            throw new ValidationFailed($errors);
        }
    }
}
