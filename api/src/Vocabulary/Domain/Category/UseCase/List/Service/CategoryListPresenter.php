<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Category\UseCase\List\Service;

use App\Vocabulary\Domain\Category\UseCase\List\CategoryListResponse;

interface CategoryListPresenter
{
    public function present(CategoryListResponse $response): void;
}
