<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Word\Service\Command;

use App\Shared\Domain\Identifier\WordIdentifier;

interface WordRemoveCommand
{
    /**
     * @throws \App\Shared\Domain\Exception\ResourceNotFound
     */
    public function remove(WordIdentifier $id): void;
}
