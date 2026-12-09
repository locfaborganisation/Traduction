<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Word\UseCase\Retrieve;

use App\Vocabulary\Domain\Word\UseCase\Retrieve\Service\WordRetrievePresenter;

interface WordRetrieveUseCase
{
    public function execute(WordRetrieveRequest $request, WordRetrievePresenter $presenter): void;
}
