<?php

declare(strict_types=1);

namespace App\Speech\Domain\Voice\UseCase\List;

use App\Speech\Domain\Voice\UseCase\List\Service\VoiceListPresenter;

interface VoiceListUseCase
{
    public function execute(VoiceListRequest $request, VoiceListPresenter $presenter): void;
}
