<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Word\UseCase\Register;

final readonly class WordRegisterRequest
{
    public function __construct(
        public string $french,
        public string $phonetic,
        public string $arabic,
        public string $category,
    ) {
    }
}
