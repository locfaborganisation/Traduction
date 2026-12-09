<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Word\UseCase\Retrieve;

use App\Vocabulary\Domain\Word\Entity\WordRetrieve;

final readonly class WordRetrieveResponse
{
    public function __construct(public WordRetrieve $word)
    {
    }
}
