<?php

declare(strict_types=1);

namespace App\Speech\Domain\AudioClip\UseCase\RegisterLegacy;

use App\Shared\Domain\Clock\Clock;
use App\Shared\Domain\Identifier\IdentifierGenerator;
use App\Shared\Domain\Identifier\WordIdentifier;
use App\Speech\Domain\AudioClip\Entity\AudioClipRegister;
use App\Speech\Domain\AudioClip\Service\Command\AudioClipRegisterCommand;
use App\Speech\Domain\AudioClip\Service\ExistenceVerification\AudioClipExistenceVerification;
use App\Speech\Domain\AudioClip\ValueObject\AudioClipIdentifier;
use App\Speech\Domain\AudioClip\ValueObject\AudioLocation;
use App\Speech\Domain\AudioClip\ValueObject\AudioSource;

final readonly class ClipRegisterLegacyInteractor implements ClipRegisterLegacyUseCase
{
    public function __construct(
        private IdentifierGenerator $identifiers,
        private Clock $clock,
        private AudioClipExistenceVerification $existence,
        private AudioClipRegisterCommand $register,
    ) {
    }

    public function execute(ClipRegisterLegacyRequest $request): void
    {
        $wordId = WordIdentifier::fromString($request->wordId);
        if ($this->existence->hasLegacyClip($wordId)) {
            return;
        }

        $this->register->register(new AudioClipRegister(
            AudioClipIdentifier::fromString($this->identifiers->generate()),
            $wordId,
            AudioLocation::remote($request->url),
            '',
            AudioSource::Legacy,
            $this->clock->now(),
        ));
    }
}
