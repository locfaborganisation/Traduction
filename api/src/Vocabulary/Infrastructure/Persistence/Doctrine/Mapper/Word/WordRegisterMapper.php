<?php

declare(strict_types=1);

namespace App\Vocabulary\Infrastructure\Persistence\Doctrine\Mapper\Word;

use App\Vocabulary\Domain\Word\Entity\WordRegister;
use App\Vocabulary\Infrastructure\Persistence\Doctrine\Entity\Word;

final readonly class WordRegisterMapper
{
    public function toEntity(WordRegister $word): Word
    {
        return new Word($word->id->value, $word->category->value, $word->french, $word->phonetic, $word->arabic);
    }
}
