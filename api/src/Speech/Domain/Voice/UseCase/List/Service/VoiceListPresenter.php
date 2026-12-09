<?php

declare(strict_types=1);

namespace App\Speech\Domain\Voice\UseCase\List\Service;

use App\Speech\Domain\Voice\UseCase\List\VoiceListResponse;

interface VoiceListPresenter
{
    public function present(VoiceListResponse $response): void;
}
