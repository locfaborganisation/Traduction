<?php

declare(strict_types=1);

namespace App\Speech\Domain\AudioClip\UseCase\RetrieveFile;

final readonly class AudioFileRetrieveRequest
{
    public function __construct(public string $file)
    {
    }
}
