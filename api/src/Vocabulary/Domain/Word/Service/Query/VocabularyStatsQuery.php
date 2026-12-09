<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Word\Service\Query;

use App\Vocabulary\Domain\Word\UseCase\Stats\Model\VocabularyStats;

interface VocabularyStatsQuery
{
    public function stats(): VocabularyStats;
}
