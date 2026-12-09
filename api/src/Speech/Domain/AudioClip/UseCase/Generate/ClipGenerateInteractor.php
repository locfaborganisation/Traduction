<?php

declare(strict_types=1);

namespace App\Speech\Domain\AudioClip\UseCase\Generate;

use App\Shared\Domain\Clock\Clock;
use App\Shared\Domain\Identifier\IdentifierGenerator;
use App\Shared\Domain\Identifier\WordIdentifier;
use App\Speech\Domain\AudioClip\Entity\AudioClip;
use App\Speech\Domain\AudioClip\Entity\AudioClipRegister;
use App\Speech\Domain\AudioClip\Service\AudioStorage;
use App\Speech\Domain\AudioClip\Service\Command\AudioClipRegisterCommand;
use App\Speech\Domain\AudioClip\Service\Query\SpokenWordQuery;
use App\Speech\Domain\AudioClip\Service\SpeechSynthesizer;
use App\Speech\Domain\AudioClip\UseCase\Generate\Service\ClipGeneratePresenter;
use App\Speech\Domain\AudioClip\ValueObject\AudioClipIdentifier;
use App\Speech\Domain\AudioClip\ValueObject\AudioFileName;
use App\Speech\Domain\AudioClip\ValueObject\AudioLocation;
use App\Speech\Domain\AudioClip\ValueObject\AudioSource;
use App\Speech\Domain\Voice\ValueObject\Voice;

final readonly class ClipGenerateInteractor implements ClipGenerateUseCase
{
    public function __construct(
        private IdentifierGenerator $identifiers,
        private Clock $clock,
        private SpokenWordQuery $words,
        private SpeechSynthesizer $synthesizer,
        private AudioStorage $storage,
        private AudioClipRegisterCommand $register,
    ) {
    }

    public function execute(ClipGenerateRequest $request, ClipGeneratePresenter $presenter): void
    {
        $wordId = WordIdentifier::fromString($request->wordId);
        $voice = Voice::from($request->voice);

        $content = $this->synthesizer->synthesize($this->words->arabicOf($wordId), $voice);

        $clipId = AudioClipIdentifier::fromString($this->identifiers->generate());
        $file = AudioFileName::forClip($clipId, $content->format);
        $this->storage->store($file, $content);

        $clip = new AudioClip($clipId, $wordId, AudioLocation::stored($file), $voice->value, AudioSource::Generated, $this->clock->now());
        $this->register->register(new AudioClipRegister(
            $clip->id,
            $clip->wordId,
            $clip->location,
            $clip->voice,
            $clip->source,
            $clip->createdAt,
        ));

        $presenter->present(new ClipGenerateResponse($clip));
    }
}
