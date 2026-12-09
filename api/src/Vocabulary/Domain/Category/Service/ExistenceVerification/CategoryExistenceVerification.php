<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Category\Service\ExistenceVerification;

use App\Vocabulary\Domain\Category\ValueObject\CategoryCode;

interface CategoryExistenceVerification
{
    public function exists(CategoryCode $code): bool;
}
