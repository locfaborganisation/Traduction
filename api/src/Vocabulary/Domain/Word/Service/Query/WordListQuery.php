<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Word\Service\Query;

use App\Vocabulary\Domain\Word\Entity\WordList;
use App\Vocabulary\Domain\Word\Filter\WordFilter;

interface WordListQuery
{
    public function list(WordFilter $filter): WordList;
}
