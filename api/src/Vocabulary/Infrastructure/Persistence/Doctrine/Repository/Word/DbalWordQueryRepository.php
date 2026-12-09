<?php

declare(strict_types=1);

namespace App\Vocabulary\Infrastructure\Persistence\Doctrine\Repository\Word;

use App\Shared\Domain\Exception\ResourceNotFound;
use App\Shared\Domain\Identifier\WordIdentifier;
use App\Shared\Infrastructure\Doctrine\DbalRow;
use App\Vocabulary\Domain\Word\Entity\WordAudio;
use App\Vocabulary\Domain\Word\Entity\WordList;
use App\Vocabulary\Domain\Word\Entity\WordRetrieve;
use App\Vocabulary\Domain\Word\Filter\WordFilter;
use App\Vocabulary\Domain\Word\Service\Query\VocabularyStatsQuery;
use App\Vocabulary\Domain\Word\Service\Query\WordListQuery;
use App\Vocabulary\Domain\Word\Service\Query\WordRetrieveQuery;
use App\Vocabulary\Domain\Word\UseCase\Stats\Model\CategoryStats;
use App\Vocabulary\Domain\Word\UseCase\Stats\Model\VocabularyStats;
use App\Vocabulary\Domain\Word\ValueObject\AudioPresence;
use App\Vocabulary\Infrastructure\Persistence\Doctrine\Mapper\Word\WordAudioMapper;
use App\Vocabulary\Infrastructure\Persistence\Doctrine\Mapper\Word\WordListMapper;
use App\Vocabulary\Infrastructure\Persistence\Doctrine\Mapper\Word\WordRetrieveMapper;
use Doctrine\DBAL\ArrayParameterType;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\ParameterType;

/**
 * Cote lecture : requetes SQL directes, avec jointure sur les clips audio du contexte Speech
 * (via la table audio_clip, sans dependre de ses classes).
 */
final readonly class DbalWordQueryRepository implements WordListQuery, WordRetrieveQuery, VocabularyStatsQuery
{
    private const string HAS_AUDIO = 'EXISTS (SELECT 1 FROM audio_clip a WHERE a.word_id = w.id)';

    public function __construct(
        private Connection $connection,
        private WordAudioMapper $audioMapper,
        private WordListMapper $listMapper,
        private WordRetrieveMapper $retrieveMapper,
    ) {
    }

    public function list(WordFilter $filter): WordList
    {
        [$where, $params] = $this->conditions($filter);

        $total = DbalRow::int(
            $this->connection->fetchAssociative('SELECT COUNT(*) AS total FROM word w WHERE '.$where, $params) ?: ['total' => 0],
            'total',
        );

        $rows = $this->connection->fetchAllAssociative(
            'SELECT w.id, w.french, w.phonetic, w.arabic, w.category_code
             FROM word w WHERE '.$where.'
             ORDER BY w.category_code, w.id
             LIMIT :limit OFFSET :offset',
            $params + ['limit' => $filter->perPage, 'offset' => $filter->offset()],
            ['limit' => ParameterType::INTEGER, 'offset' => ParameterType::INTEGER],
        );

        $audio = $this->audioOf(array_map(static fn (array $row): string => DbalRow::string($row, 'id'), $rows));

        return new WordList(
            array_map(
                fn (array $row) => $this->listMapper->fromRow($row, $audio[DbalRow::string($row, 'id')] ?? null),
                $rows,
            ),
            $total,
            $filter->page,
            $filter->perPage,
        );
    }

    public function retrieve(WordIdentifier $id): WordRetrieve
    {
        $row = $this->connection->fetchAssociative(
            'SELECT w.id, w.french, w.phonetic, w.arabic, w.category_code FROM word w WHERE w.id = :id',
            ['id' => $id->value],
        );
        if (false === $row) {
            throw ResourceNotFound::word($id->value);
        }

        return $this->retrieveMapper->fromRow($row, $this->audioOf([$id->value])[$id->value] ?? null);
    }

    public function stats(): VocabularyStats
    {
        $rows = $this->connection->fetchAllAssociative(
            'SELECT c.code,
                    COUNT(w.id) AS words,
                    COALESCE(SUM(CASE WHEN w.id IS NOT NULL AND '.self::HAS_AUDIO.' THEN 1 ELSE 0 END), 0) AS with_audio
             FROM category c
             LEFT JOIN word w ON w.category_code = c.code
             GROUP BY c.code
             ORDER BY c.code',
        );

        $byCategory = array_map(
            static fn (array $row): CategoryStats => new CategoryStats(
                DbalRow::string($row, 'code'),
                DbalRow::int($row, 'words'),
                DbalRow::int($row, 'with_audio'),
            ),
            $rows,
        );

        return new VocabularyStats(
            array_sum(array_map(static fn (CategoryStats $c): int => $c->words, $byCategory)),
            array_sum(array_map(static fn (CategoryStats $c): int => $c->withAudio, $byCategory)),
            $byCategory,
        );
    }

    /**
     * @return array{0: string, 1: array<string, string>}
     */
    private function conditions(WordFilter $filter): array
    {
        $where = ['1 = 1'];
        $params = [];

        if ('' !== $filter->category) {
            $where[] = 'w.category_code = :category';
            $params['category'] = $filter->category;
        }

        if ('' !== $filter->query) {
            $where[] = "(w.french LIKE :q ESCAPE '!' OR w.phonetic LIKE :q ESCAPE '!' OR w.arabic LIKE :q ESCAPE '!')";
            $params['q'] = '%'.strtr($filter->query, ['!' => '!!', '%' => '!%', '_' => '!_']).'%';
        }

        match ($filter->audio) {
            AudioPresence::With => $where[] = self::HAS_AUDIO,
            AudioPresence::Without => $where[] = 'NOT '.self::HAS_AUDIO,
            AudioPresence::Any => null,
        };

        return [implode(' AND ', $where), $params];
    }

    /**
     * @param list<string> $wordIds
     *
     * @return array<string, WordAudio>
     */
    private function audioOf(array $wordIds): array
    {
        if ([] === $wordIds) {
            return [];
        }

        $rows = $this->connection->fetchAllAssociative(
            'SELECT id, word_id, location, voice, source, created_at FROM audio_clip WHERE word_id IN (:ids)',
            ['ids' => $wordIds],
            ['ids' => ArrayParameterType::STRING],
        );

        return $this->audioMapper->preferredByWord($rows);
    }
}
