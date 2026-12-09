<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Word\Entity;

use App\Shared\Domain\Identifier\WordIdentifier;
use App\Vocabulary\Domain\Category\ValueObject\CategoryCode;

final readonly class WordRegister
{
    public function __construct(
        public WordIdentifier $id,
        public CategoryCode $category,
        public string $french,
        public string $phonetic,
        public string $arabic,
    ) {
    }
}
