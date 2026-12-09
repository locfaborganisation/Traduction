<?php

declare(strict_types=1);

namespace App\Speech\Domain\AudioClip\UseCase\Upload;

use App\Speech\Domain\AudioClip\UseCase\Upload\Service\ClipUploadPresenter;

final readonly class ClipUploadUseCaseWithRequestValidation implements ClipUploadUseCase
{
    public function __construct(
        private ClipUploadUseCase $next,
        private ClipUploadRequestValidator $validator,
    ) {
    }

    public function execute(ClipUploadRequest $request, ClipUploadPresenter $presenter): void
    {
        $this->validator->validate($request);
        $this->next->execute($request, $presenter);
    }
}
