<?php

declare(strict_types=1);

namespace App\Shared\Domain\Transaction;

interface Transaction
{
    /**
     * Execute l'operation dans une transaction : commit si elle aboutit, rollback si elle echoue.
     *
     * @template T
     *
     * @param callable(): T $operation
     *
     * @return T
     */
    public function run(callable $operation): mixed;
}
