<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Word\Entity;

final readonly class Word
{
    public function __construct(
        public string $id,
        public string $french,
        public string $phonetic,
        public string $arabic,
        public string $category,
        public ?WordAudio $audio,
    ) {
    }
}
