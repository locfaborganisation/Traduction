<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Word\UseCase\Retrieve;

final readonly class WordRetrieveRequest
{
    public function __construct(public string $id)
    {
    }
}
