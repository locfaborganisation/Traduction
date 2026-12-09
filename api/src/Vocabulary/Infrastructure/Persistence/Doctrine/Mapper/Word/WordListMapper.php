<?php

declare(strict_types=1);

namespace App\Vocabulary\Infrastructure\Persistence\Doctrine\Mapper\Word;

use App\Shared\Infrastructure\Doctrine\DbalRow;
use App\Vocabulary\Domain\Word\Entity\Word;
use App\Vocabulary\Domain\Word\Entity\WordAudio;

final readonly class WordListMapper
{
    /**
     * @param array<string, mixed> $row
     */
    public function fromRow(array $row, ?WordAudio $audio): Word
    {
        return new Word(
            DbalRow::string($row, 'id'),
            DbalRow::string($row, 'french'),
            DbalRow::string($row, 'phonetic'),
            DbalRow::string($row, 'arabic'),
            DbalRow::string($row, 'category_code'),
            $audio,
        );
    }
}
