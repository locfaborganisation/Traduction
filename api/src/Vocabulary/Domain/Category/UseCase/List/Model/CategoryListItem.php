<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Category\UseCase\List\Model;

final readonly class CategoryListItem
{
    public function __construct(
        public string $code,
        public string $label,
        public int $wordCount,
    ) {
    }
}
