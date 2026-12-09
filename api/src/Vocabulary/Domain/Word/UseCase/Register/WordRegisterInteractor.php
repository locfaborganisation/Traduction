<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Word\UseCase\Register;

use App\Shared\Domain\Identifier\IdentifierGenerator;
use App\Shared\Domain\Identifier\WordIdentifier;
use App\Vocabulary\Domain\Category\ValueObject\CategoryCode;
use App\Vocabulary\Domain\Word\Entity\WordRegister;
use App\Vocabulary\Domain\Word\Service\Command\WordRegisterCommand;
use App\Vocabulary\Domain\Word\Service\Query\WordRetrieveQuery;
use App\Vocabulary\Domain\Word\UseCase\Register\Service\WordRegisterPresenter;

final readonly class WordRegisterInteractor implements WordRegisterUseCase
{
    public function __construct(
        private IdentifierGenerator $identifiers,
        private WordRegisterCommand $command,
        private WordRetrieveQuery $query,
    ) {
    }

    public function execute(WordRegisterRequest $request, WordRegisterPresenter $presenter): void
    {
        $id = WordIdentifier::fromString($this->identifiers->generate());

        $this->command->register(new WordRegister(
            $id,
            CategoryCode::fromString($request->category),
            $request->french,
            $request->phonetic,
            $request->arabic,
        ));

        $presenter->present(new WordRegisterResponse($this->query->retrieve($id)));
    }
}
