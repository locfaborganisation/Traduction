<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Word\UseCase\Update;

use App\Shared\Domain\Identifier\WordIdentifier;
use App\Vocabulary\Domain\Category\ValueObject\CategoryCode;
use App\Vocabulary\Domain\Word\Entity\WordUpdate;
use App\Vocabulary\Domain\Word\Service\Command\WordUpdateCommand;
use App\Vocabulary\Domain\Word\Service\Query\WordRetrieveQuery;
use App\Vocabulary\Domain\Word\UseCase\Update\Service\WordUpdatePresenter;

final readonly class WordUpdateInteractor implements WordUpdateUseCase
{
    public function __construct(
        private WordUpdateCommand $command,
        private WordRetrieveQuery $query,
    ) {
    }

    public function execute(WordUpdateRequest $request, WordUpdatePresenter $presenter): void
    {
        $id = WordIdentifier::fromString($request->id);

        $this->command->update(new WordUpdate(
            $id,
            CategoryCode::fromString($request->category),
            $request->french,
            $request->phonetic,
            $request->arabic,
        ));

        $presenter->present(new WordUpdateResponse($this->query->retrieve($id)));
    }
}
