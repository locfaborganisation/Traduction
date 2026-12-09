<?php

declare(strict_types=1);

namespace App\Speech\Domain\AudioClip\UseCase\Upload;

use App\Shared\Domain\Clock\Clock;
use App\Shared\Domain\Exception\ResourceNotFound;
use App\Shared\Domain\Identifier\IdentifierGenerator;
use App\Shared\Domain\Identifier\WordIdentifier;
use App\Speech\Domain\AudioClip\Entity\AudioClip;
use App\Speech\Domain\AudioClip\Entity\AudioClipRegister;
use App\Speech\Domain\AudioClip\Service\AudioStorage;
use App\Speech\Domain\AudioClip\Service\Command\AudioClipRegisterCommand;
use App\Speech\Domain\AudioClip\Service\Query\SpokenWordQuery;
use App\Speech\Domain\AudioClip\UseCase\Upload\Service\ClipUploadPresenter;
use App\Speech\Domain\AudioClip\ValueObject\AudioClipIdentifier;
use App\Speech\Domain\AudioClip\ValueObject\AudioContent;
use App\Speech\Domain\AudioClip\ValueObject\AudioFileName;
use App\Speech\Domain\AudioClip\ValueObject\AudioFormat;
use App\Speech\Domain\AudioClip\ValueObject\AudioLocation;
use App\Speech\Domain\AudioClip\ValueObject\AudioSource;

final readonly class ClipUploadInteractor implements ClipUploadUseCase
{
    public function __construct(
        private IdentifierGenerator $identifiers,
        private Clock $clock,
        private SpokenWordQuery $words,
        private AudioStorage $storage,
        private AudioClipRegisterCommand $register,
    ) {
    }

    public function execute(ClipUploadRequest $request, ClipUploadPresenter $presenter): void
    {
        $wordId = WordIdentifier::fromString($request->wordId);
        if (!$this->words->exists($wordId)) {
            throw ResourceNotFound::word($wordId->value);
        }

        $format = AudioFormat::tryFromMimeType($request->mimeType) ?? throw new \LogicException('Format audio non valide.');
        $clipId = AudioClipIdentifier::fromString($this->identifiers->generate());
        $file = AudioFileName::forClip($clipId, $format);
        $this->storage->store($file, new AudioContent($request->bytes, $format));

        $clip = new AudioClip($clipId, $wordId, AudioLocation::stored($file), '', AudioSource::Recorded, $this->clock->now());
        $this->register->register(new AudioClipRegister(
            $clip->id,
            $clip->wordId,
            $clip->location,
            $clip->voice,
            $clip->source,
            $clip->createdAt,
        ));

        $presenter->present(new ClipUploadResponse($clip));
    }
}
