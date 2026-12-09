<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Word\UseCase\Import;

use App\Shared\Domain\Transaction\Transaction;

final readonly class WordImportUseCaseWithTransaction implements WordImportUseCase
{
    public function __construct(
        private WordImportUseCase $next,
        private Transaction $transaction,
    ) {
    }

    public function execute(WordImportRequest $request): WordImportResponse
    {
        return $this->transaction->run(fn () => $this->next->execute($request));
    }
}
