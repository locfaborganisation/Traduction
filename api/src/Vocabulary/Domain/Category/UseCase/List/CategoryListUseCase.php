<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Category\UseCase\List;

use App\Vocabulary\Domain\Category\UseCase\List\Service\CategoryListPresenter;

interface CategoryListUseCase
{
    public function execute(CategoryListRequest $request, CategoryListPresenter $presenter): void;
}
