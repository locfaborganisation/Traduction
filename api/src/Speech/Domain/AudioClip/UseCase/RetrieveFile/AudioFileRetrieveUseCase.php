<?php

declare(strict_types=1);

namespace App\Speech\Domain\AudioClip\UseCase\RetrieveFile;

use App\Speech\Domain\AudioClip\ValueObject\StoredAudio;

interface AudioFileRetrieveUseCase
{
    /**
     * @throws \App\Shared\Domain\Exception\ResourceNotFound
     */
    public function execute(AudioFileRetrieveRequest $request): StoredAudio;
}
