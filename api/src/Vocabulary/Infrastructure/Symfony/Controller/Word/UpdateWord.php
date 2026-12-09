<?php

declare(strict_types=1);

namespace App\Vocabulary\Infrastructure\Symfony\Controller\Word;

use App\Vocabulary\Domain\Word\UseCase\Update\WordUpdateRequest;
use App\Vocabulary\Domain\Word\UseCase\Update\WordUpdateUseCase;
use App\Vocabulary\Presentation\Json\Word\WordUpdateJsonPresenter;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

final readonly class UpdateWord
{
    public function __construct(
        private WordUpdateUseCase $useCase,
        private WordUpdateJsonPresenter $presenter,
    ) {
    }

    #[Route('/api/words/{id}', name: 'api_words_update', methods: ['PUT'])]
    public function __invoke(WordUpdateRequest $request): JsonResponse
    {
        $this->useCase->execute($request, $this->presenter);

        return $this->presenter->response();
    }
}
