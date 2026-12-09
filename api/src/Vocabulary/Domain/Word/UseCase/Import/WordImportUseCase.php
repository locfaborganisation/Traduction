<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Word\UseCase\Import;

interface WordImportUseCase
{
    /**
     * Idempotent : un mot deja present dans la categorie est retrouve, pas duplique.
     */
    public function execute(WordImportRequest $request): WordImportResponse;
}
