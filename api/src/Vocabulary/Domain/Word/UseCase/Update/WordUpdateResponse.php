<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Word\UseCase\Update;

use App\Vocabulary\Domain\Word\Entity\WordRetrieve;

final readonly class WordUpdateResponse
{
    public function __construct(public WordRetrieve $word)
    {
    }
}
