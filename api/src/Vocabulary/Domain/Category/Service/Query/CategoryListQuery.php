<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Category\Service\Query;

use App\Vocabulary\Domain\Category\UseCase\List\Model\CategoryListItem;

interface CategoryListQuery
{
    /**
     * @return list<CategoryListItem>
     */
    public function list(): array;
}
