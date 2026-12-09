<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Word\UseCase\Update;

use App\Shared\Domain\Transaction\Transaction;
use App\Vocabulary\Domain\Word\UseCase\Update\Service\WordUpdatePresenter;

final readonly class WordUpdateUseCaseWithTransaction implements WordUpdateUseCase
{
    public function __construct(
        private WordUpdateUseCase $next,
        private Transaction $transaction,
    ) {
    }

    public function execute(WordUpdateRequest $request, WordUpdatePresenter $presenter): void
    {
        $this->transaction->run(fn () => $this->next->execute($request, $presenter));
    }
}
