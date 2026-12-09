<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Word\UseCase\Register;

use App\Shared\Domain\Exception\ValidationFailed;
use App\Vocabulary\Domain\Category\Service\ExistenceVerification\CategoryExistenceVerification;
use App\Vocabulary\Domain\Category\ValueObject\CategoryCode;
use App\Vocabulary\Domain\Word\Service\ExistenceVerification\WordExistenceVerification;

final readonly class WordRegisterPolicyValidator
{
    public function __construct(
        private CategoryExistenceVerification $categories,
        private WordExistenceVerification $words,
    ) {
    }

    /**
     * @throws ValidationFailed
     */
    public function validate(WordRegisterRequest $request): void
    {
        $category = CategoryCode::fromString($request->category);

        if (!$this->categories->exists($category)) {
            throw new ValidationFailed(['category' => 'Categorie inconnue.']);
        }

        if ($this->words->existsInCategory($category, $request->french, $request->arabic)) {
            throw new ValidationFailed(['french' => 'Ce mot existe deja dans cette categorie.']);
        }
    }
}
