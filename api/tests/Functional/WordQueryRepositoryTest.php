<?php

declare(strict_types=1);

namespace App\Tests\Functional;

use App\Shared\Domain\Identifier\WordIdentifier;
use App\Tests\Support\DatabaseWebTestCase;
use App\Vocabulary\Domain\Word\Service\Query\WordRetrieveQuery;

final class WordQueryRepositoryTest extends DatabaseWebTestCase
{
    public function testRecordedBeatsGeneratedBeatsLegacyInTheReadModel(): void
    {
        $this->insertCategory('mots1', 'Mots 1');
        $this->insertWord('w1', 'mots1', 'Oui', 'Iyyeh', 'إييه');
        $this->insertClip('legacy', 'w1', 'https://example.org/a.mp3', '', 'legacy', '2026-05-01 10:00:00');
        $this->insertClip('generated', 'w1', 'generated.mp3', 'ar-MA-MounaNeural', 'generated', '2026-04-01 10:00:00');

        $query = static::getContainer()->get(WordRetrieveQuery::class);

        self::assertSame('generated', $this->preferredClipId($query));

        $this->insertClip('recorded-old', 'w1', 'recorded-old.mp3', '', 'recorded', '2026-01-01 10:00:00');
        $this->insertClip('recorded-new', 'w1', 'recorded-new.mp3', '', 'recorded', '2026-02-01 10:00:00');

        self::assertSame('recorded-new', $this->preferredClipId($query));
    }

    private function preferredClipId(WordRetrieveQuery $query): string
    {
        $audio = $query->retrieve(WordIdentifier::fromString('w1'))->audio;
        self::assertNotNull($audio);

        return $audio->id;
    }
}
