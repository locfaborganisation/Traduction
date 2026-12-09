<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Word\UseCase\Register;

use App\Vocabulary\Domain\Word\Entity\WordRetrieve;

final readonly class WordRegisterResponse
{
    public function __construct(public WordRetrieve $word)
    {
    }
}
