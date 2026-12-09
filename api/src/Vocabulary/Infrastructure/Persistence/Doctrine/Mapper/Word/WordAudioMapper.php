<?php

declare(strict_types=1);

namespace App\Vocabulary\Infrastructure\Persistence\Doctrine\Mapper\Word;

use App\Shared\Domain\Identifier\WordIdentifier;
use App\Shared\Infrastructure\Doctrine\DbalRow;
use App\Speech\Domain\AudioClip\Entity\AudioClip;
use App\Speech\Domain\AudioClip\Entity\AudioClipList;
use App\Speech\Domain\AudioClip\ValueObject\AudioClipIdentifier;
use App\Speech\Domain\AudioClip\ValueObject\AudioLocation;
use App\Speech\Domain\AudioClip\ValueObject\AudioSource;
use App\Vocabulary\Domain\Word\Entity\WordAudio;

/**
 * Transforme les lignes de la table audio_clip en clip prefere par mot,
 * selon la regle de preference portee par le domaine Speech.
 */
final readonly class WordAudioMapper
{
    /**
     * @param list<array<string, mixed>> $rows
     *
     * @return array<string, WordAudio> clip prefere, indexe par identifiant de mot
     */
    public function preferredByWord(array $rows): array
    {
        $clipsByWord = [];
        foreach ($rows as $row) {
            $wordId = DbalRow::string($row, 'word_id');
            $clipsByWord[$wordId][] = new AudioClip(
                AudioClipIdentifier::fromString(DbalRow::string($row, 'id')),
                WordIdentifier::fromString($wordId),
                AudioLocation::fromString(DbalRow::string($row, 'location')),
                DbalRow::string($row, 'voice'),
                AudioSource::from(DbalRow::string($row, 'source')),
                new \DateTimeImmutable(DbalRow::string($row, 'created_at')),
            );
        }

        $preferred = [];
        foreach ($clipsByWord as $wordId => $clips) {
            $clip = (new AudioClipList($clips))->preferred();
            $preferred[(string) $wordId] = new WordAudio($clip->id->value, $clip->location->value, $clip->voice, $clip->source->value);
        }

        return $preferred;
    }
}
