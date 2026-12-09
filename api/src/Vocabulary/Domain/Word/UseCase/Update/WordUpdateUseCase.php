<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Word\UseCase\Update;

use App\Vocabulary\Domain\Word\UseCase\Update\Service\WordUpdatePresenter;

interface WordUpdateUseCase
{
    public function execute(WordUpdateRequest $request, WordUpdatePresenter $presenter): void;
}
