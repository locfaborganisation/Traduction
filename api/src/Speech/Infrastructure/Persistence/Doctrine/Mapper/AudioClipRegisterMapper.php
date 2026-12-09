<?php

declare(strict_types=1);

namespace App\Speech\Infrastructure\Persistence\Doctrine\Mapper;

use App\Speech\Domain\AudioClip\Entity\AudioClipRegister;
use App\Speech\Infrastructure\Persistence\Doctrine\Entity\AudioClip;

final readonly class AudioClipRegisterMapper
{
    public function toEntity(AudioClipRegister $clip): AudioClip
    {
        return new AudioClip(
            $clip->id->value,
            $clip->wordId->value,
            $clip->location->value,
            $clip->voice,
            $clip->source->value,
            $clip->createdAt,
        );
    }
}
