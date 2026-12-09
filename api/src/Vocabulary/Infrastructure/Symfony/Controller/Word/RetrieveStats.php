<?php

declare(strict_types=1);

namespace App\Vocabulary\Infrastructure\Symfony\Controller\Word;

use App\Vocabulary\Domain\Word\UseCase\Stats\VocabularyStatsRequest;
use App\Vocabulary\Domain\Word\UseCase\Stats\VocabularyStatsUseCase;
use App\Vocabulary\Presentation\Json\Word\VocabularyStatsJsonPresenter;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

final readonly class RetrieveStats
{
    public function __construct(
        private VocabularyStatsUseCase $useCase,
        private VocabularyStatsJsonPresenter $presenter,
    ) {
    }

    #[Route('/api/stats', name: 'api_stats', methods: ['GET'])]
    public function __invoke(): JsonResponse
    {
        $this->useCase->execute(new VocabularyStatsRequest(), $this->presenter);

        return $this->presenter->response();
    }
}
