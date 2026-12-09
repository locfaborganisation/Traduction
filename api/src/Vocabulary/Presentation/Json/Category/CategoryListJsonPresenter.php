<?php

declare(strict_types=1);

namespace App\Vocabulary\Presentation\Json\Category;

use App\Vocabulary\Domain\Category\UseCase\List\CategoryListResponse;
use App\Vocabulary\Domain\Category\UseCase\List\Model\CategoryListItem;
use App\Vocabulary\Domain\Category\UseCase\List\Service\CategoryListPresenter;
use Symfony\Component\HttpFoundation\JsonResponse;

final class CategoryListJsonPresenter implements CategoryListPresenter
{
    private ?JsonResponse $response = null;

    public function present(CategoryListResponse $response): void
    {
        $this->response = new JsonResponse(array_map(
            static fn (CategoryListItem $category): array => [
                'code' => $category->code,
                'label' => $category->label,
                'wordCount' => $category->wordCount,
            ],
            $response->categories,
        ));
    }

    public function response(): JsonResponse
    {
        return $this->response ?? throw new \LogicException('Aucune reponse presentee.');
    }
}
