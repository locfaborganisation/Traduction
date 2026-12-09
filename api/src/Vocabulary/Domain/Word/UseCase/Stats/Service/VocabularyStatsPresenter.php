<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Word\UseCase\Stats\Service;

use App\Vocabulary\Domain\Word\UseCase\Stats\VocabularyStatsResponse;

interface VocabularyStatsPresenter
{
    public function present(VocabularyStatsResponse $response): void;
}
