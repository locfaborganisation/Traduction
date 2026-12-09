<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Word\UseCase\Register;

use App\Shared\Domain\Exception\ValidationFailed;
use App\Vocabulary\Domain\Word\Service\Validation\WordFieldsValidator;

final readonly class WordRegisterRequestValidator
{
    public function __construct(private WordFieldsValidator $fields)
    {
    }

    /**
     * @throws ValidationFailed
     */
    public function validate(WordRegisterRequest $request): void
    {
        $errors = $this->fields->validate($request->french, $request->phonetic, $request->arabic, $request->category);
        if ([] !== $errors) {
            throw new ValidationFailed($errors);
        }
    }
}
