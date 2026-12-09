<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Word\UseCase\Remove;

final readonly class WordRemoveRequest
{
    public function __construct(public string $id)
    {
    }
}
