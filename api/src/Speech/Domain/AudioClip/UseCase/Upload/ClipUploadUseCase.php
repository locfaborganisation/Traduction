<?php

declare(strict_types=1);

namespace App\Speech\Domain\AudioClip\UseCase\Upload;

use App\Speech\Domain\AudioClip\UseCase\Upload\Service\ClipUploadPresenter;

interface ClipUploadUseCase
{
    public function execute(ClipUploadRequest $request, ClipUploadPresenter $presenter): void;
}
