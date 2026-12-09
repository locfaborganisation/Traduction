<?php

declare(strict_types=1);

namespace App\Tests\Double;

use App\Shared\Domain\Transaction\Transaction;

final class RecordingTransaction implements Transaction
{
    public int $started = 0;
    public int $rolledBack = 0;

    public function run(callable $operation): mixed
    {
        ++$this->started;

        try {
            return $operation();
        } catch (\Throwable $exception) {
            ++$this->rolledBack;

            throw $exception;
        }
    }
}
