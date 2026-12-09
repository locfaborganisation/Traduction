<?php

declare(strict_types=1);

namespace App\Speech\Domain\AudioClip\Service\ExistenceVerification;

use App\Shared\Domain\Identifier\WordIdentifier;

interface AudioClipExistenceVerification
{
    public function hasLegacyClip(WordIdentifier $wordId): bool;
}
