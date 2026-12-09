<?php

declare(strict_types=1);

namespace App\Speech\Domain\AudioClip\Service\Command;

use App\Shared\Domain\Identifier\WordIdentifier;
use App\Speech\Domain\AudioClip\ValueObject\AudioLocation;

interface AudioClipRemoveCommand
{
    /**
     * Supprime tous les clips du mot et renvoie leurs emplacements.
     *
     * @return list<AudioLocation>
     */
    public function removeOfWord(WordIdentifier $wordId): array;
}
