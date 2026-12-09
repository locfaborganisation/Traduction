<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Word\UseCase\Stats\Model;

final readonly class CategoryStats
{
    public function __construct(
        public string $code,
        public int $words,
        public int $withAudio,
    ) {
    }
}
