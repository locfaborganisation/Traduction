<?php

declare(strict_types=1);

namespace App\Speech\Domain\AudioClip\UseCase\GenerateMissing\Service;

use App\Speech\Domain\AudioClip\UseCase\GenerateMissing\ClipGenerateMissingResponse;

interface ClipGenerateMissingPresenter
{
    public function present(ClipGenerateMissingResponse $response): void;
}
