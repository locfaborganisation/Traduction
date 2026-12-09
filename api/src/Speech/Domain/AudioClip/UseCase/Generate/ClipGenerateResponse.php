<?php

declare(strict_types=1);

namespace App\Speech\Domain\AudioClip\UseCase\Generate;

use App\Speech\Domain\AudioClip\Entity\AudioClip;

final readonly class ClipGenerateResponse
{
    public function __construct(public AudioClip $clip)
    {
    }
}
