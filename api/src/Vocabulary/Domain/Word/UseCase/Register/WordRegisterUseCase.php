<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Word\UseCase\Register;

use App\Vocabulary\Domain\Word\UseCase\Register\Service\WordRegisterPresenter;

interface WordRegisterUseCase
{
    public function execute(WordRegisterRequest $request, WordRegisterPresenter $presenter): void;
}
