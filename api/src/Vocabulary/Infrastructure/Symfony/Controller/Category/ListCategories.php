<?php

declare(strict_types=1);

namespace App\Vocabulary\Infrastructure\Symfony\Controller\Category;

use App\Vocabulary\Domain\Category\UseCase\List\CategoryListRequest;
use App\Vocabulary\Domain\Category\UseCase\List\CategoryListUseCase;
use App\Vocabulary\Presentation\Json\Category\CategoryListJsonPresenter;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

final readonly class ListCategories
{
    public function __construct(
        private CategoryListUseCase $useCase,
        private CategoryListJsonPresenter $presenter,
    ) {
    }

    #[Route('/api/categories', name: 'api_categories_list', methods: ['GET'])]
    public function __invoke(): JsonResponse
    {
        $this->useCase->execute(new CategoryListRequest(), $this->presenter);

        return $this->presenter->response();
    }
}
