<?php

declare(strict_types=1);

namespace App\Speech\Domain\Voice\UseCase\List;

use App\Speech\Domain\Voice\UseCase\List\Service\VoiceListPresenter;
use App\Speech\Domain\Voice\ValueObject\Voice;

final readonly class VoiceListInteractor implements VoiceListUseCase
{
    public function execute(VoiceListRequest $request, VoiceListPresenter $presenter): void
    {
        $presenter->present(new VoiceListResponse(Voice::cases()));
    }
}
