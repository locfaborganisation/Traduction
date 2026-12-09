<?php

declare(strict_types=1);

namespace App\Speech\Domain\AudioClip\UseCase\GenerateMissing\Model;

use App\Shared\Domain\Identifier\WordIdentifier;

final readonly class WordToVoice
{
    public function __construct(
        public WordIdentifier $id,
        public string $arabic,
    ) {
    }
}
