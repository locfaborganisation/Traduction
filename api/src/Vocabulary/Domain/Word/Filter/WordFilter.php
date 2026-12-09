<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Word\Filter;

use App\Vocabulary\Domain\Word\ValueObject\AudioPresence;

/**
 * Filtre de liste : une chaine vide signifie "pas de filtre" pour query et category.
 */
final readonly class WordFilter
{
    public function __construct(
        public string $query,
        public string $category,
        public AudioPresence $audio,
        public int $page,
        public int $perPage,
    ) {
    }

    public function offset(): int
    {
        return ($this->page - 1) * $this->perPage;
    }
}
