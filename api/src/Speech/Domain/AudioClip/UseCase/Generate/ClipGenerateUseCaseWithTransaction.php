<?php

declare(strict_types=1);

namespace App\Speech\Domain\AudioClip\UseCase\Generate;

use App\Shared\Domain\Transaction\Transaction;
use App\Speech\Domain\AudioClip\UseCase\Generate\Service\ClipGeneratePresenter;

final readonly class ClipGenerateUseCaseWithTransaction implements ClipGenerateUseCase
{
    public function __construct(
        private ClipGenerateUseCase $next,
        private Transaction $transaction,
    ) {
    }

    public function execute(ClipGenerateRequest $request, ClipGeneratePresenter $presenter): void
    {
        $this->transaction->run(fn () => $this->next->execute($request, $presenter));
    }
}
