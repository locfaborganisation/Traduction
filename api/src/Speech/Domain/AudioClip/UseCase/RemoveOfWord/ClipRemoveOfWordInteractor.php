<?php

declare(strict_types=1);

namespace App\Speech\Domain\AudioClip\UseCase\RemoveOfWord;

use App\Shared\Domain\Identifier\WordIdentifier;
use App\Speech\Domain\AudioClip\Service\AudioStorage;
use App\Speech\Domain\AudioClip\Service\Command\AudioClipRemoveCommand;

final readonly class ClipRemoveOfWordInteractor implements ClipRemoveOfWordUseCase
{
    public function __construct(
        private AudioClipRemoveCommand $command,
        private AudioStorage $storage,
    ) {
    }

    public function execute(ClipRemoveOfWordRequest $request): void
    {
        foreach ($this->command->removeOfWord(WordIdentifier::fromString($request->wordId)) as $location) {
            if (!$location->isRemote()) {
                $this->storage->remove($location->fileName());
            }
        }
    }
}
