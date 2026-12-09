<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Word\UseCase\List;

use App\Vocabulary\Domain\Word\Entity\WordList;

final readonly class WordListResponse
{
    public function __construct(public WordList $words)
    {
    }
}
