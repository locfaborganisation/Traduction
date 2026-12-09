<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Word\UseCase\Retrieve\Service;

use App\Vocabulary\Domain\Word\UseCase\Retrieve\WordRetrieveResponse;

interface WordRetrievePresenter
{
    public function present(WordRetrieveResponse $response): void;
}
