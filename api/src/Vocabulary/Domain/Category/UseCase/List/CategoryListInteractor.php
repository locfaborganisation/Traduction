<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Category\UseCase\List;

use App\Vocabulary\Domain\Category\Service\Query\CategoryListQuery;
use App\Vocabulary\Domain\Category\UseCase\List\Service\CategoryListPresenter;

final readonly class CategoryListInteractor implements CategoryListUseCase
{
    public function __construct(private CategoryListQuery $query)
    {
    }

    public function execute(CategoryListRequest $request, CategoryListPresenter $presenter): void
    {
        $presenter->present(new CategoryListResponse($this->query->list()));
    }
}
