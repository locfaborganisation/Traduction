<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Word\UseCase\Remove;

use App\Shared\Domain\Transaction\Transaction;

final readonly class WordRemoveUseCaseWithTransaction implements WordRemoveUseCase
{
    public function __construct(
        private WordRemoveUseCase $next,
        private Transaction $transaction,
    ) {
    }

    public function execute(WordRemoveRequest $request): void
    {
        $this->transaction->run(fn () => $this->next->execute($request));
    }
}
