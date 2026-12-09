<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Word\UseCase\Stats;

use App\Vocabulary\Domain\Word\UseCase\Stats\Service\VocabularyStatsPresenter;

interface VocabularyStatsUseCase
{
    public function execute(VocabularyStatsRequest $request, VocabularyStatsPresenter $presenter): void;
}
