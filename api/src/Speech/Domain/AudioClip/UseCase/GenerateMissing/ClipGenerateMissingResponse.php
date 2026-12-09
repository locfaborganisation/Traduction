<?php

declare(strict_types=1);

namespace App\Speech\Domain\AudioClip\UseCase\GenerateMissing;

final readonly class ClipGenerateMissingResponse
{
    public function __construct(
        public int $generated,
        public int $failed,
        public int $remaining,
    ) {
    }
}
