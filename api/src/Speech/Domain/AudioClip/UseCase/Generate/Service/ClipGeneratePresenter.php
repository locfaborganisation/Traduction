<?php

declare(strict_types=1);

namespace App\Speech\Domain\AudioClip\UseCase\Generate\Service;

use App\Speech\Domain\AudioClip\UseCase\Generate\ClipGenerateResponse;

interface ClipGeneratePresenter
{
    public function present(ClipGenerateResponse $response): void;
}
