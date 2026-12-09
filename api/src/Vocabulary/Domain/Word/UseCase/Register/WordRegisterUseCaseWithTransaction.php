<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Word\UseCase\Register;

use App\Shared\Domain\Transaction\Transaction;
use App\Vocabulary\Domain\Word\UseCase\Register\Service\WordRegisterPresenter;

final readonly class WordRegisterUseCaseWithTransaction implements WordRegisterUseCase
{
    public function __construct(
        private WordRegisterUseCase $next,
        private Transaction $transaction,
    ) {
    }

    public function execute(WordRegisterRequest $request, WordRegisterPresenter $presenter): void
    {
        $this->transaction->run(fn () => $this->next->execute($request, $presenter));
    }
}
