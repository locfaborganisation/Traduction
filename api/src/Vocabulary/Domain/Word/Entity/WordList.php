<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Word\Entity;

final readonly class WordList
{
    /**
     * @param list<Word> $items
     */
    public function __construct(
        public array $items,
        public int $total,
        public int $page,
        public int $perPage,
    ) {
    }
}
