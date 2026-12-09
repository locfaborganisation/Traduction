<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Word\UseCase\Import;

final readonly class WordImportRequest
{
    public function __construct(
        public string $category,
        public string $french,
        public string $phonetic,
        public string $arabic,
    ) {
    }
}
