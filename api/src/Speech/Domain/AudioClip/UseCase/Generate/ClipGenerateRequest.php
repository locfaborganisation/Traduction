<?php

declare(strict_types=1);

namespace App\Speech\Domain\AudioClip\UseCase\Generate;

final readonly class ClipGenerateRequest
{
    public function __construct(
        public string $wordId,
        public string $voice,
    ) {
    }
}
