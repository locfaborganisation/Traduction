<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Category\UseCase\List;

use App\Vocabulary\Domain\Category\UseCase\List\Model\CategoryListItem;

final readonly class CategoryListResponse
{
    /**
     * @param list<CategoryListItem> $categories
     */
    public function __construct(public array $categories)
    {
    }
}
