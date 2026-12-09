<?php

declare(strict_types=1);

namespace App\Speech\Infrastructure\Persistence\Doctrine\Repository;

use App\Shared\Domain\Exception\ResourceNotFound;
use App\Shared\Domain\Identifier\WordIdentifier;
use App\Shared\Infrastructure\Doctrine\DbalRow;
use App\Speech\Domain\AudioClip\Service\Query\SpokenWordQuery;
use App\Speech\Domain\AudioClip\UseCase\GenerateMissing\Model\WordToVoice;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\ParameterType;

/**
 * Lit les mots du vocabulaire par SQL : Speech ne depend pas des classes du contexte Vocabulary.
 */
final readonly class DbalSpokenWordQuery implements SpokenWordQuery
{
    private const string WITHOUT_AUDIO = 'NOT EXISTS (SELECT 1 FROM audio_clip a WHERE a.word_id = w.id)';

    public function __construct(private Connection $connection)
    {
    }

    public function exists(WordIdentifier $wordId): bool
    {
        return false !== $this->connection->fetchOne('SELECT 1 FROM word WHERE id = :id', ['id' => $wordId->value]);
    }

    public function arabicOf(WordIdentifier $wordId): string
    {
        $arabic = $this->connection->fetchOne('SELECT arabic FROM word WHERE id = :id', ['id' => $wordId->value]);
        if (!\is_string($arabic)) {
            throw ResourceNotFound::word($wordId->value);
        }

        return $arabic;
    }

    public function withoutAudio(int $limit): array
    {
        $rows = $this->connection->fetchAllAssociative(
            'SELECT w.id, w.arabic FROM word w WHERE '.self::WITHOUT_AUDIO.' ORDER BY w.category_code, w.id LIMIT :limit',
            ['limit' => $limit],
            ['limit' => ParameterType::INTEGER],
        );

        return array_map(
            static fn (array $row): WordToVoice => new WordToVoice(
                WordIdentifier::fromString(DbalRow::string($row, 'id')),
                DbalRow::string($row, 'arabic'),
            ),
            $rows,
        );
    }

    public function countWithoutAudio(): int
    {
        return DbalRow::int(
            $this->connection->fetchAssociative('SELECT COUNT(*) AS total FROM word w WHERE '.self::WITHOUT_AUDIO) ?: ['total' => 0],
            'total',
        );
    }
}
