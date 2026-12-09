<?php

declare(strict_types=1);

namespace App\Vocabulary\Infrastructure\Symfony\Controller\Word;

use App\Vocabulary\Domain\Word\UseCase\List\WordListRequest;
use App\Vocabulary\Domain\Word\UseCase\List\WordListUseCase;
use App\Vocabulary\Presentation\Json\Word\WordListJsonPresenter;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

final readonly class ListWords
{
    public function __construct(
        private WordListUseCase $useCase,
        private WordListJsonPresenter $presenter,
    ) {
    }

    #[Route('/api/words', name: 'api_words_list', methods: ['GET'])]
    public function __invoke(WordListRequest $request): JsonResponse
    {
        $this->useCase->execute($request, $this->presenter);

        return $this->presenter->response();
    }
}
