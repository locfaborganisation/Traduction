<?php

declare(strict_types=1);

namespace App\Tests\Support;

use App\Tests\Double\InMemoryAudioStorage;
use App\Tests\Double\InMemorySpeechSynthesizer;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Platforms\SQLitePlatform;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * Base des tests avec vraie base (SQLite en memoire) : le schema est cree depuis le mapping Doctrine
 * et le noyau n'est pas redemarre entre deux requetes, pour garder la connexion (et donc les donnees).
 */
abstract class DatabaseWebTestCase extends WebTestCase
{
    protected KernelBrowser $client;
    protected Connection $connection;
    protected InMemorySpeechSynthesizer $synthesizer;
    protected InMemoryAudioStorage $storage;

    protected function setUp(): void
    {
        $this->client = static::createClient();
        $this->client->disableReboot();

        $container = static::getContainer();
        $entityManager = $container->get(EntityManagerInterface::class);
        $this->connection = $entityManager->getConnection();
        self::assertInstanceOf(SQLitePlatform::class, $this->connection->getDatabasePlatform(), 'Les tests ne doivent jamais toucher une base reelle.');
        (new SchemaTool($entityManager))->createSchema($entityManager->getMetadataFactory()->getAllMetadata());

        $this->synthesizer = $container->get(InMemorySpeechSynthesizer::class);
        $this->storage = $container->get(InMemoryAudioStorage::class);
    }

    protected static function text(mixed $value): string
    {
        return \is_string($value) ? $value : throw new \UnexpectedValueException('Texte attendu.');
    }

    protected function countRows(string $table): int
    {
        $count = $this->connection->fetchOne('SELECT COUNT(*) FROM '.$table);

        return \is_int($count) || \is_string($count) ? (int) $count : 0;
    }

    protected function insertCategory(string $code, string $label): void
    {
        $this->connection->insert('category', ['code' => $code, 'label' => $label]);
    }

    protected function insertWord(string $id, string $category, string $french, string $phonetic, string $arabic): void
    {
        $this->connection->insert('word', [
            'id' => $id,
            'category_code' => $category,
            'french' => $french,
            'phonetic' => $phonetic,
            'arabic' => $arabic,
        ]);
    }

    protected function insertClip(string $id, string $wordId, string $location, string $voice, string $source, string $createdAt = '2026-01-01 10:00:00'): void
    {
        $this->connection->insert('audio_clip', [
            'id' => $id,
            'word_id' => $wordId,
            'location' => $location,
            'voice' => $voice,
            'source' => $source,
            'created_at' => $createdAt,
        ]);
    }

    /**
     * @param array<string, mixed>|null $body
     *
     * @return array<mixed>
     */
    protected function json(string $method, string $uri, ?array $body = null): array
    {
        $this->client->request($method, $uri, server: ['CONTENT_TYPE' => 'application/json'], content: null === $body ? null : json_encode($body, \JSON_THROW_ON_ERROR));

        return $this->decoded();
    }

    /**
     * @return array<mixed>
     */
    protected function decoded(): array
    {
        $content = (string) $this->client->getResponse()->getContent();
        if ('' === $content) {
            return [];
        }

        $data = json_decode($content, true, flags: \JSON_THROW_ON_ERROR);
        \assert(\is_array($data));

        return $data;
    }
}
