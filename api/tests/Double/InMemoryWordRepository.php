<?php

declare(strict_types=1);

namespace App\Tests\Double;

use App\Shared\Domain\Exception\ResourceNotFound;
use App\Shared\Domain\Identifier\WordIdentifier;
use App\Vocabulary\Domain\Category\ValueObject\CategoryCode;
use App\Vocabulary\Domain\Word\Entity\WordRegister;
use App\Vocabulary\Domain\Word\Entity\WordRetrieve;
use App\Vocabulary\Domain\Word\Entity\WordUpdate;
use App\Vocabulary\Domain\Word\Service\Command\WordRegisterCommand;
use App\Vocabulary\Domain\Word\Service\Command\WordRemoveCommand;
use App\Vocabulary\Domain\Word\Service\Command\WordUpdateCommand;
use App\Vocabulary\Domain\Word\Service\ExistenceVerification\WordExistenceVerification;
use App\Vocabulary\Domain\Word\Service\Query\WordRetrieveQuery;

final class InMemoryWordRepository implements WordRegisterCommand, WordUpdateCommand, WordRemoveCommand, WordExistenceVerification, WordRetrieveQuery
{
    /** @var array<string, WordRetrieve> */
    private array $words = [];

    public function register(WordRegister $word): void
    {
        $this->words[$word->id->value] = new WordRetrieve($word->id->value, $word->french, $word->phonetic, $word->arabic, $word->category->value, null);
    }

    public function update(WordUpdate $word): void
    {
        $this->retrieve($word->id);
        $this->words[$word->id->value] = new WordRetrieve($word->id->value, $word->french, $word->phonetic, $word->arabic, $word->category->value, null);
    }

    public function remove(WordIdentifier $id): void
    {
        $this->retrieve($id);
        unset($this->words[$id->value]);
    }

    public function retrieve(WordIdentifier $id): WordRetrieve
    {
        return $this->words[$id->value] ?? throw ResourceNotFound::word($id->value);
    }

    public function existsInCategory(CategoryCode $category, string $french, string $arabic): bool
    {
        return null !== $this->find($category, $french, $arabic);
    }

    public function existsInCategoryBesides(WordIdentifier $id, CategoryCode $category, string $french, string $arabic): bool
    {
        $found = $this->find($category, $french, $arabic);

        return null !== $found && $found->id !== $id->value;
    }

    public function identifierInCategory(CategoryCode $category, string $french, string $arabic): WordIdentifier
    {
        $found = $this->find($category, $french, $arabic) ?? throw ResourceNotFound::word($french);

        return WordIdentifier::fromString($found->id);
    }

    public function count(): int
    {
        return \count($this->words);
    }

    private function find(CategoryCode $category, string $french, string $arabic): ?WordRetrieve
    {
        foreach ($this->words as $word) {
            if ($word->category === $category->value && $word->french === $french && $word->arabic === $arabic) {
                return $word;
            }
        }

        return null;
    }
}
