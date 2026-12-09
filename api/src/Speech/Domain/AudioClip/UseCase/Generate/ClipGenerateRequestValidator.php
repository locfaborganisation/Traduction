<?php

declare(strict_types=1);

namespace App\Speech\Domain\AudioClip\UseCase\Generate;

use App\Shared\Domain\Exception\ValidationFailed;
use App\Speech\Domain\Voice\ValueObject\Voice;

final readonly class ClipGenerateRequestValidator
{
    /**
     * @throws ValidationFailed
     */
    public function validate(ClipGenerateRequest $request): void
    {
        if (null === Voice::tryFrom($request->voice)) {
            throw new ValidationFailed(['voice' => 'Voix inconnue.']);
        }
    }
}
