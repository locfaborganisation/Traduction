<?php

declare(strict_types=1);

namespace App\Vocabulary\Presentation\Json\Word;

use App\Vocabulary\Domain\Word\UseCase\Stats\Model\CategoryStats;
use App\Vocabulary\Domain\Word\UseCase\Stats\Service\VocabularyStatsPresenter;
use App\Vocabulary\Domain\Word\UseCase\Stats\VocabularyStatsResponse;
use Symfony\Component\HttpFoundation\JsonResponse;

final class VocabularyStatsJsonPresenter implements VocabularyStatsPresenter
{
    private ?JsonResponse $response = null;

    public function present(VocabularyStatsResponse $response): void
    {
        $stats = $response->stats;

        $this->response = new JsonResponse([
            'words' => $stats->words,
            'withAudio' => $stats->withAudio,
            'byCategory' => array_map(
                static fn (CategoryStats $category): array => [
                    'code' => $category->code,
                    'words' => $category->words,
                    'withAudio' => $category->withAudio,
                ],
                $stats->byCategory,
            ),
        ]);
    }

    public function response(): JsonResponse
    {
        return $this->response ?? throw new \LogicException('Aucune reponse presentee.');
    }
}
