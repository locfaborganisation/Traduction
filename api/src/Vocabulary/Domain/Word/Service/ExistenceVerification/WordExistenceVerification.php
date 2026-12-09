<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Word\Service\ExistenceVerification;

use App\Shared\Domain\Identifier\WordIdentifier;
use App\Vocabulary\Domain\Category\ValueObject\CategoryCode;

interface WordExistenceVerification
{
    /**
     * Un mot de meme texte francais et arabe existe-t-il deja dans la categorie ?
     */
    public function existsInCategory(CategoryCode $category, string $french, string $arabic): bool;

    /**
     * Idem, en ignorant le mot donne (cas de la mise a jour).
     */
    public function existsInCategoryBesides(WordIdentifier $id, CategoryCode $category, string $french, string $arabic): bool;

    /**
     * @throws \App\Shared\Domain\Exception\ResourceNotFound
     */
    public function identifierInCategory(CategoryCode $category, string $french, string $arabic): WordIdentifier;
}
