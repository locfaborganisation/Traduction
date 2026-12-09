<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Word\UseCase\Import;

use App\Shared\Domain\Identifier\IdentifierGenerator;
use App\Shared\Domain\Identifier\WordIdentifier;
use App\Vocabulary\Domain\Category\Service\Command\CategoryEnsureCommand;
use App\Vocabulary\Domain\Category\ValueObject\CategoryCode;
use App\Vocabulary\Domain\Category\ValueObject\CategoryLabel;
use App\Vocabulary\Domain\Word\Entity\WordRegister;
use App\Vocabulary\Domain\Word\Service\Command\WordRegisterCommand;
use App\Vocabulary\Domain\Word\Service\ExistenceVerification\WordExistenceVerification;

final readonly class WordImportInteractor implements WordImportUseCase
{
    public function __construct(
        private IdentifierGenerator $identifiers,
        private CategoryEnsureCommand $categories,
        private WordExistenceVerification $existence,
        private WordRegisterCommand $register,
    ) {
    }

    public function execute(WordImportRequest $request): WordImportResponse
    {
        $category = CategoryCode::fromString($request->category);
        $this->categories->ensure($category, CategoryLabel::forCode($category));

        if ($this->existence->existsInCategory($category, $request->french, $request->arabic)) {
            return new WordImportResponse(
                $this->existence->identifierInCategory($category, $request->french, $request->arabic),
                false,
            );
        }

        $id = WordIdentifier::fromString($this->identifiers->generate());
        $this->register->register(new WordRegister($id, $category, $request->french, $request->phonetic, $request->arabic));

        return new WordImportResponse($id, true);
    }
}
