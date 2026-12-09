<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Word\UseCase\Remove\Service;

use App\Shared\Domain\Identifier\WordIdentifier;

interface WordAudioCleanup
{
    /**
     * Supprime les clips audio rattaches au mot supprime.
     */
    public function clear(WordIdentifier $id): void;
}
