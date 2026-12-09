<?php

declare(strict_types=1);

namespace App\Speech\Domain\AudioClip\UseCase\Upload\Service;

use App\Speech\Domain\AudioClip\UseCase\Upload\ClipUploadResponse;

interface ClipUploadPresenter
{
    public function present(ClipUploadResponse $response): void;
}
