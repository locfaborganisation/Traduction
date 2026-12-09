<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Word\UseCase\List;

/**
 * Valeurs brutes de la query string ; validees par WordListRequestValidator.
 */
final readonly class WordListRequest
{
    public function __construct(
        public string $query,
        public string $category,
        public string $hasAudio,
        public string $page,
        public string $perPage,
    ) {
    }
}
