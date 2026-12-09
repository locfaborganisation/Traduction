<?php

declare(strict_types=1);

namespace App\Tests\Functional;

use App\Tests\Support\DatabaseWebTestCase;
use Symfony\Bundle\FrameworkBundle\Console\Application;
use Symfony\Component\Console\Tester\CommandTester;

final class ImportVocabularyCommandTest extends DatabaseWebTestCase
{
    public function testImportCreatesWordsCategoriesAndLegacyClips(): void
    {
        $tester = $this->runImport();

        self::assertSame(0, $tester->getStatusCode());
        $display = (string) preg_replace('/\s+/', ' ', $tester->getDisplay());
        self::assertStringContainsString('4 mots crees', $display);
        self::assertStringContainsString('1 lignes ignorees', $display);

        self::assertSame(
            [['code' => 'mots1', 'label' => 'Mots 1'], ['code' => 'verbA-I', 'label' => 'Verbes A-I']],
            $this->connection->fetchAllAssociative('SELECT code, label FROM category ORDER BY code'),
        );
        self::assertSame(
            [['source' => 'legacy', 'location' => 'https://example.org/chraa.mp3']],
            $this->connection->fetchAllAssociative('SELECT source, location FROM audio_clip'),
        );
    }

    public function testImportIsIdempotent(): void
    {
        $this->runImport();
        $second = $this->runImport();

        self::assertStringContainsString('0 mots crees, 4 deja presents', (string) preg_replace('/\s+/', ' ', $second->getDisplay()));
        self::assertSame(4, $this->countRows('word'));
        self::assertSame(1, $this->countRows('audio_clip'));
    }

    public function testImportedLegacyClipIsExposedByTheApi(): void
    {
        $this->runImport();

        $page = $this->json('GET', '/api/words?q=Acheter');

        self::assertIsArray($page['items']);
        $item = $page['items'][0];
        self::assertIsArray($item);
        $audio = $item['audio'];
        self::assertIsArray($audio);
        self::assertSame(['url' => 'https://example.org/chraa.mp3', 'voice' => '', 'source' => 'legacy'], array_diff_key($audio, ['id' => true]));
    }

    public function testMissingDirectoryFails(): void
    {
        $tester = $this->runImport(__DIR__.'/does-not-exist');

        self::assertSame(1, $tester->getStatusCode());
    }

    private function runImport(?string $directory = null): CommandTester
    {
        $application = new Application(self::$kernel ?? self::bootKernel());
        $tester = new CommandTester($application->find('app:vocabulary:import'));
        $tester->execute(['--dir' => $directory ?? __DIR__.'/../fixtures/vocabulary']);

        return $tester;
    }
}
