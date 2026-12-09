<?php

declare(strict_types=1);

namespace App\Vocabulary\Infrastructure\Persistence\Doctrine\Mapper\Word;

use App\Vocabulary\Domain\Word\Entity\WordUpdate;
use App\Vocabulary\Infrastructure\Persistence\Doctrine\Entity\Word;

final readonly class WordUpdateMapper
{
    public function applyTo(Word $entity, WordUpdate $word): void
    {
        $entity->change($word->category->value, $word->french, $word->phonetic, $word->arabic);
    }
}
