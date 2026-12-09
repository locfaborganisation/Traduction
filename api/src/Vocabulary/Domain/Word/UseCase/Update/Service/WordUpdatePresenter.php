<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Word\UseCase\Update\Service;

use App\Vocabulary\Domain\Word\UseCase\Update\WordUpdateResponse;

interface WordUpdatePresenter
{
    public function present(WordUpdateResponse $response): void;
}
