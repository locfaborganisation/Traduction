<?php

declare(strict_types=1);

namespace App\Tests\Double;

use App\Shared\Domain\Identifier\WordIdentifier;
use App\Speech\Domain\AudioClip\Entity\AudioClipRegister;
use App\Speech\Domain\AudioClip\Service\Command\AudioClipRegisterCommand;
use App\Speech\Domain\AudioClip\Service\Command\AudioClipRemoveCommand;
use App\Speech\Domain\AudioClip\Service\ExistenceVerification\AudioClipExistenceVerification;
use App\Speech\Domain\AudioClip\ValueObject\AudioSource;

final class InMemoryAudioClipRepository implements AudioClipRegisterCommand, AudioClipRemoveCommand, AudioClipExistenceVerification
{
    /** @var list<AudioClipRegister> */
    public array $clips = [];

    public function register(AudioClipRegister $clip): void
    {
        $this->clips[] = $clip;
    }

    public function removeOfWord(WordIdentifier $wordId): array
    {
        $locations = [];
        $kept = [];
        foreach ($this->clips as $clip) {
            if ($clip->wordId->equals($wordId)) {
                $locations[] = $clip->location;
            } else {
                $kept[] = $clip;
            }
        }
        $this->clips = $kept;

        return $locations;
    }

    public function hasLegacyClip(WordIdentifier $wordId): bool
    {
        foreach ($this->clips as $clip) {
            if ($clip->wordId->equals($wordId) && AudioSource::Legacy === $clip->source) {
                return true;
            }
        }

        return false;
    }

    public function hasClipFor(WordIdentifier $wordId): bool
    {
        foreach ($this->clips as $clip) {
            if ($clip->wordId->equals($wordId)) {
                return true;
            }
        }

        return false;
    }
}
