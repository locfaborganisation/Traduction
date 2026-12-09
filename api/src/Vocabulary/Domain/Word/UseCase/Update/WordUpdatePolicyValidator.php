<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Word\UseCase\Update;

use App\Shared\Domain\Exception\ValidationFailed;
use App\Shared\Domain\Identifier\WordIdentifier;
use App\Vocabulary\Domain\Category\Service\ExistenceVerification\CategoryExistenceVerification;
use App\Vocabulary\Domain\Category\ValueObject\CategoryCode;
use App\Vocabulary\Domain\Word\Service\ExistenceVerification\WordExistenceVerification;

final readonly class WordUpdatePolicyValidator
{
    public function __construct(
        private CategoryExistenceVerification $categories,
        private WordExistenceVerification $words,
    ) {
    }

    /**
     * @throws ValidationFailed
     */
    public function validate(WordUpdateRequest $request): void
    {
        $category = CategoryCode::fromString($request->category);

        if (!$this->categories->exists($category)) {
            throw new ValidationFailed(['category' => 'Categorie inconnue.']);
        }

        $id = WordIdentifier::fromString($request->id);
        if ($this->words->existsInCategoryBesides($id, $category, $request->french, $request->arabic)) {
            throw new ValidationFailed(['french' => 'Ce mot existe deja dans cette categorie.']);
        }
    }
}
