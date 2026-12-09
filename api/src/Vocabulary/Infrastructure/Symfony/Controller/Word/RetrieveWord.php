<?php

declare(strict_types=1);

namespace App\Vocabulary\Infrastructure\Symfony\Controller\Word;

use App\Vocabulary\Domain\Word\UseCase\Retrieve\WordRetrieveRequest;
use App\Vocabulary\Domain\Word\UseCase\Retrieve\WordRetrieveUseCase;
use App\Vocabulary\Presentation\Json\Word\WordRetrieveJsonPresenter;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

final readonly class RetrieveWord
{
    public function __construct(
        private WordRetrieveUseCase $useCase,
        private WordRetrieveJsonPresenter $presenter,
    ) {
    }

    #[Route('/api/words/{id}', name: 'api_words_retrieve', methods: ['GET'])]
    public function __invoke(WordRetrieveRequest $request): JsonResponse
    {
        $this->useCase->execute($request, $this->presenter);

        return $this->presenter->response();
    }
}
