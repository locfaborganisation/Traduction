<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Word\Service\Query;

use App\Shared\Domain\Identifier\WordIdentifier;
use App\Vocabulary\Domain\Word\Entity\WordRetrieve;

interface WordRetrieveQuery
{
    /**
     * @throws \App\Shared\Domain\Exception\ResourceNotFound
     */
    public function retrieve(WordIdentifier $id): WordRetrieve;
}
