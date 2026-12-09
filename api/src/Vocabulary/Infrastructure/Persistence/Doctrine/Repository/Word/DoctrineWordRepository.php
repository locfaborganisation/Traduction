<?php

declare(strict_types=1);

namespace App\Vocabulary\Infrastructure\Persistence\Doctrine\Repository\Word;

use App\Shared\Domain\Exception\ResourceNotFound;
use App\Shared\Domain\Identifier\WordIdentifier;
use App\Vocabulary\Domain\Category\ValueObject\CategoryCode;
use App\Vocabulary\Domain\Word\Entity\WordRegister;
use App\Vocabulary\Domain\Word\Entity\WordUpdate;
use App\Vocabulary\Domain\Word\Service\Command\WordRegisterCommand;
use App\Vocabulary\Domain\Word\Service\Command\WordRemoveCommand;
use App\Vocabulary\Domain\Word\Service\Command\WordUpdateCommand;
use App\Vocabulary\Domain\Word\Service\ExistenceVerification\WordExistenceVerification;
use App\Vocabulary\Infrastructure\Persistence\Doctrine\Entity\Word;
use App\Vocabulary\Infrastructure\Persistence\Doctrine\Mapper\Word\WordRegisterMapper;
use App\Vocabulary\Infrastructure\Persistence\Doctrine\Mapper\Word\WordUpdateMapper;
use Doctrine\ORM\EntityManagerInterface;

final readonly class DoctrineWordRepository implements WordRegisterCommand, WordUpdateCommand, WordRemoveCommand, WordExistenceVerification
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private WordRegisterMapper $registerMapper,
        private WordUpdateMapper $updateMapper,
    ) {
    }

    public function register(WordRegister $word): void
    {
        $this->entityManager->persist($this->registerMapper->toEntity($word));
        $this->entityManager->flush();
    }

    public function update(WordUpdate $word): void
    {
        $this->updateMapper->applyTo($this->find($word->id), $word);
        $this->entityManager->flush();
    }

    public function remove(WordIdentifier $id): void
    {
        $this->entityManager->remove($this->find($id));
        $this->entityManager->flush();
    }

    public function existsInCategory(CategoryCode $category, string $french, string $arabic): bool
    {
        return null !== $this->findByNaturalKey($category, $french, $arabic);
    }

    public function existsInCategoryBesides(WordIdentifier $id, CategoryCode $category, string $french, string $arabic): bool
    {
        $found = $this->findByNaturalKey($category, $french, $arabic);

        return null !== $found && $found->id() !== $id->value;
    }

    public function identifierInCategory(CategoryCode $category, string $french, string $arabic): WordIdentifier
    {
        $found = $this->findByNaturalKey($category, $french, $arabic)
            ?? throw ResourceNotFound::word(\sprintf('%s/%s', $category->value, $french));

        return WordIdentifier::fromString($found->id());
    }

    private function find(WordIdentifier $id): Word
    {
        return $this->entityManager->find(Word::class, $id->value) ?? throw ResourceNotFound::word($id->value);
    }

    private function findByNaturalKey(CategoryCode $category, string $french, string $arabic): ?Word
    {
        return $this->entityManager->getRepository(Word::class)->findOneBy([
            'categoryCode' => $category->value,
            'french' => $french,
            'arabic' => $arabic,
        ]);
    }
}
