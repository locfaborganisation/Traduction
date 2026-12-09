<?php

declare(strict_types=1);

namespace App\Speech\Domain\AudioClip\UseCase\GenerateMissing;

use App\Speech\Domain\AudioClip\UseCase\GenerateMissing\Service\ClipGenerateMissingPresenter;

final readonly class ClipGenerateMissingUseCaseWithRequestValidation implements ClipGenerateMissingUseCase
{
    public function __construct(
        private ClipGenerateMissingUseCase $next,
        private ClipGenerateMissingRequestValidator $validator,
    ) {
    }

    public function execute(ClipGenerateMissingRequest $request, ClipGenerateMissingPresenter $presenter): void
    {
        $this->validator->validate($request);
        $this->next->execute($request, $presenter);
    }
}
