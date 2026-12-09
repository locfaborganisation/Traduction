<?php

declare(strict_types=1);

namespace App\Speech\Domain\AudioClip\UseCase\RemoveOfWord;

interface ClipRemoveOfWordUseCase
{
    public function execute(ClipRemoveOfWordRequest $request): void;
}
