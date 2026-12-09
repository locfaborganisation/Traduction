<?php

declare(strict_types=1);

namespace App\Tests\Double;

use App\Vocabulary\Domain\Category\Service\Command\CategoryEnsureCommand;
use App\Vocabulary\Domain\Category\Service\ExistenceVerification\CategoryExistenceVerification;
use App\Vocabulary\Domain\Category\ValueObject\CategoryCode;
use App\Vocabulary\Domain\Category\ValueObject\CategoryLabel;

final class InMemoryCategoryRepository implements CategoryEnsureCommand, CategoryExistenceVerification
{
    /** @var array<string, string> */
    public array $labels = [];

    public function ensure(CategoryCode $code, CategoryLabel $label): void
    {
        $this->labels[$code->value] = $label->value;
    }

    public function exists(CategoryCode $code): bool
    {
        return isset($this->labels[$code->value]);
    }
}
