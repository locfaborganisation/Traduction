<?php

declare(strict_types=1);

namespace App\Speech\Domain\AudioClip\ValueObject;

final readonly class AudioContent
{
    public function __construct(
        public string $bytes,
        public AudioFormat $format,
    ) {
    }
}
