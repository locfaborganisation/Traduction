<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Word\UseCase\Import;

use App\Shared\Domain\Identifier\WordIdentifier;

final readonly class WordImportResponse
{
    public function __construct(
        public WordIdentifier $id,
        public bool $created,
    ) {
    }
}
