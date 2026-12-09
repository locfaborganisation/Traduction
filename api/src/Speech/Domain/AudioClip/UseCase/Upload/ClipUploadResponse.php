<?php

declare(strict_types=1);

namespace App\Speech\Domain\AudioClip\UseCase\Upload;

use App\Speech\Domain\AudioClip\Entity\AudioClip;

final readonly class ClipUploadResponse
{
    public function __construct(public AudioClip $clip)
    {
    }
}
