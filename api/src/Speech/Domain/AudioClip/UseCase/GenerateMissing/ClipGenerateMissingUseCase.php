<?php

declare(strict_types=1);

namespace App\Speech\Domain\AudioClip\UseCase\GenerateMissing;

use App\Speech\Domain\AudioClip\UseCase\GenerateMissing\Service\ClipGenerateMissingPresenter;

interface ClipGenerateMissingUseCase
{
    public function execute(ClipGenerateMissingRequest $request, ClipGenerateMissingPresenter $presenter): void;
}
