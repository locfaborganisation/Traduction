<?php

declare(strict_types=1);

namespace App\Speech\Domain\AudioClip\UseCase\RetrieveFile;

use App\Speech\Domain\AudioClip\Service\AudioStorage;
use App\Speech\Domain\AudioClip\ValueObject\AudioFileName;
use App\Speech\Domain\AudioClip\ValueObject\StoredAudio;

final readonly class AudioFileRetrieveInteractor implements AudioFileRetrieveUseCase
{
    public function __construct(private AudioStorage $storage)
    {
    }

    public function execute(AudioFileRetrieveRequest $request): StoredAudio
    {
        return $this->storage->open(AudioFileName::fromString($request->file));
    }
}
