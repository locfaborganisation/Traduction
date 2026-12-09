<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Word\UseCase\List\Service;

use App\Vocabulary\Domain\Word\UseCase\List\WordListResponse;

interface WordListPresenter
{
    public function present(WordListResponse $response): void;
}
