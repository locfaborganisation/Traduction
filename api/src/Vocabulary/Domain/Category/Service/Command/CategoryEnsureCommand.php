<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Category\Service\Command;

use App\Vocabulary\Domain\Category\ValueObject\CategoryCode;
use App\Vocabulary\Domain\Category\ValueObject\CategoryLabel;

interface CategoryEnsureCommand
{
    /**
     * Cree la categorie si elle n'existe pas, met son libelle a jour sinon.
     */
    public function ensure(CategoryCode $code, CategoryLabel $label): void;
}
