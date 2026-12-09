<?php

declare(strict_types=1);

namespace App\Speech\Domain\AudioClip\UseCase\RemoveOfWord;

final readonly class ClipRemoveOfWordRequest
{
    public function __construct(public string $wordId)
    {
    }
}
