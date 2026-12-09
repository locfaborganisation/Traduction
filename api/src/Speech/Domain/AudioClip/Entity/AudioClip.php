<?php

declare(strict_types=1);

namespace App\Speech\Domain\AudioClip\Entity;

use App\Shared\Domain\Identifier\WordIdentifier;
use App\Speech\Domain\AudioClip\ValueObject\AudioClipIdentifier;
use App\Speech\Domain\AudioClip\ValueObject\AudioLocation;
use App\Speech\Domain\AudioClip\ValueObject\AudioSource;

final readonly class AudioClip
{
    /**
     * @param string $voice code de la voix, vide pour un clip enregistre ou legacy
     */
    public function __construct(
        public AudioClipIdentifier $id,
        public WordIdentifier $wordId,
        public AudioLocation $location,
        public string $voice,
        public AudioSource $source,
        public \DateTimeImmutable $createdAt,
    ) {
    }
}
