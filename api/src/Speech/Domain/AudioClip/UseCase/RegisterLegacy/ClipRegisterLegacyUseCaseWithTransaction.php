<?php

declare(strict_types=1);

namespace App\Speech\Domain\AudioClip\UseCase\RegisterLegacy;

use App\Shared\Domain\Transaction\Transaction;

final readonly class ClipRegisterLegacyUseCaseWithTransaction implements ClipRegisterLegacyUseCase
{
    public function __construct(
        private ClipRegisterLegacyUseCase $next,
        private Transaction $transaction,
    ) {
    }

    public function execute(ClipRegisterLegacyRequest $request): void
    {
        $this->transaction->run(fn () => $this->next->execute($request));
    }
}
