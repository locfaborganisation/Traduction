<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Word\UseCase\Stats;

use App\Vocabulary\Domain\Word\UseCase\Stats\Model\VocabularyStats;

final readonly class VocabularyStatsResponse
{
    public function __construct(public VocabularyStats $stats)
    {
    }
}
