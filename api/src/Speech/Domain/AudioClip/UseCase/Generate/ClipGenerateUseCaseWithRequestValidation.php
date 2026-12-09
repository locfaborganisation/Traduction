<?php

declare(strict_types=1);

namespace App\Speech\Domain\AudioClip\UseCase\Generate;

use App\Speech\Domain\AudioClip\UseCase\Generate\Service\ClipGeneratePresenter;

final readonly class ClipGenerateUseCaseWithRequestValidation implements ClipGenerateUseCase
{
    public function __construct(
        private ClipGenerateUseCase $next,
        private ClipGenerateRequestValidator $validator,
    ) {
    }

    public function execute(ClipGenerateRequest $request, ClipGeneratePresenter $presenter): void
    {
        $this->validator->validate($request);
        $this->next->execute($request, $presenter);
    }
}
