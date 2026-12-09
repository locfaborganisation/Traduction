<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Word\Service\Command;

use App\Vocabulary\Domain\Word\Entity\WordUpdate;

interface WordUpdateCommand
{
    /**
     * @throws \App\Shared\Domain\Exception\ResourceNotFound
     */
    public function update(WordUpdate $word): void;
}
