<?php

declare(strict_types=1);

namespace App\Speech\Domain\AudioClip\UseCase\RegisterLegacy;

final readonly class ClipRegisterLegacyRequest
{
    public function __construct(
        public string $wordId,
        public string $url,
    ) {
    }
}
