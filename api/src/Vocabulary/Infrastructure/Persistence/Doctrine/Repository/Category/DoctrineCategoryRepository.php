<?php

declare(strict_types=1);

namespace App\Vocabulary\Infrastructure\Persistence\Doctrine\Repository\Category;

use App\Vocabulary\Domain\Category\Service\Command\CategoryEnsureCommand;
use App\Vocabulary\Domain\Category\Service\ExistenceVerification\CategoryExistenceVerification;
use App\Vocabulary\Domain\Category\ValueObject\CategoryCode;
use App\Vocabulary\Domain\Category\ValueObject\CategoryLabel;
use App\Vocabulary\Infrastructure\Persistence\Doctrine\Entity\Category;
use Doctrine\ORM\EntityManagerInterface;

final readonly class DoctrineCategoryRepository implements CategoryEnsureCommand, CategoryExistenceVerification
{
    public function __construct(private EntityManagerInterface $entityManager)
    {
    }

    public function ensure(CategoryCode $code, CategoryLabel $label): void
    {
        $category = $this->entityManager->find(Category::class, $code->value);

        if (null === $category) {
            $this->entityManager->persist(new Category($code->value, $label->value));
        } elseif ($category->label() !== $label->value) {
            $category->rename($label->value);
        }

        $this->entityManager->flush();
    }

    public function exists(CategoryCode $code): bool
    {
        return null !== $this->entityManager->find(Category::class, $code->value);
    }
}
