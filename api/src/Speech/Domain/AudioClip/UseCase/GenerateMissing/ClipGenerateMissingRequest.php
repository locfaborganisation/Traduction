<?php

declare(strict_types=1);

namespace App\Speech\Domain\AudioClip\UseCase\GenerateMissing;

final readonly class ClipGenerateMissingRequest
{
    public function __construct(
        public string $voice,
        public int $limit,
    ) {
    }
}
