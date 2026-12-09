<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Word\UseCase\Remove;

interface WordRemoveUseCase
{
    public function execute(WordRemoveRequest $request): void;
}
