<?php

declare(strict_types=1);

namespace App\Speech\Domain\AudioClip\UseCase\Upload;

use App\Shared\Domain\Transaction\Transaction;
use App\Speech\Domain\AudioClip\UseCase\Upload\Service\ClipUploadPresenter;

final readonly class ClipUploadUseCaseWithTransaction implements ClipUploadUseCase
{
    public function __construct(
        private ClipUploadUseCase $next,
        private Transaction $transaction,
    ) {
    }

    public function execute(ClipUploadRequest $request, ClipUploadPresenter $presenter): void
    {
        $this->transaction->run(fn () => $this->next->execute($request, $presenter));
    }
}
