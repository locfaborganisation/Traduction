<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Word\UseCase\Stats;

use App\Vocabulary\Domain\Word\Service\Query\VocabularyStatsQuery;
use App\Vocabulary\Domain\Word\UseCase\Stats\Service\VocabularyStatsPresenter;

final readonly class VocabularyStatsInteractor implements VocabularyStatsUseCase
{
    public function __construct(private VocabularyStatsQuery $query)
    {
    }

    public function execute(VocabularyStatsRequest $request, VocabularyStatsPresenter $presenter): void
    {
        $presenter->present(new VocabularyStatsResponse($this->query->stats()));
    }
}
