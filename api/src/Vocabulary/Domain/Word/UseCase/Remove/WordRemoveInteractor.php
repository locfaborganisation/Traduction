<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Word\UseCase\Remove;

use App\Shared\Domain\Identifier\WordIdentifier;
use App\Vocabulary\Domain\Word\Service\Command\WordRemoveCommand;
use App\Vocabulary\Domain\Word\UseCase\Remove\Service\WordAudioCleanup;

final readonly class WordRemoveInteractor implements WordRemoveUseCase
{
    public function __construct(
        private WordRemoveCommand $command,
        private WordAudioCleanup $audioCleanup,
    ) {
    }

    public function execute(WordRemoveRequest $request): void
    {
        $id = WordIdentifier::fromString($request->id);

        $this->command->remove($id);
        $this->audioCleanup->clear($id);
    }
}
