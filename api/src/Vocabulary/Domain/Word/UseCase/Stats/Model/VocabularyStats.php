<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Word\UseCase\Stats\Model;

final readonly class VocabularyStats
{
    /**
     * @param list<CategoryStats> $byCategory
     */
    public function __construct(
        public int $words,
        public int $withAudio,
        public array $byCategory,
    ) {
    }
}
