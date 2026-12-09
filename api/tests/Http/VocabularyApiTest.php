<?php

declare(strict_types=1);

namespace App\Tests\Http;

use App\Tests\Support\DatabaseWebTestCase;

/**
 * Contrat HTTP du vocabulaire : GET /api/categories, /api/words (+ filtres), /api/words/{id}, POST, PUT, DELETE, /api/stats, /api/health.
 */
final class VocabularyApiTest extends DatabaseWebTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->insertCategory('mots1', 'Mots 1');
        $this->insertCategory('expr2', 'Expressions 2');
        $this->insertCategory('vide', 'Vide');
        $this->insertWord('00000000-0000-7000-8000-000000000001', 'mots1', 'Oui', 'Iyyeh', 'إييه');
        $this->insertWord('00000000-0000-7000-8000-000000000002', 'mots1', 'Non', 'Lla', 'لا');
        $this->insertWord('00000000-0000-7000-8000-000000000003', 'expr2', 'Bonjour', 'Sba7 elkhir', 'صْباح الخير');
        $this->insertClip('c1', '00000000-0000-7000-8000-000000000003', 'c1.mp3', 'ar-MA-MounaNeural', 'generated');
        $this->insertClip('c2', '00000000-0000-7000-8000-000000000003', 'https://example.org/legacy.mp3', '', 'legacy', '2026-06-01 10:00:00');
    }

    public function testHealth(): void
    {
        self::assertSame(['status' => 'ok'], $this->json('GET', '/api/health'));
        self::assertResponseStatusCodeSame(200);
    }

    public function testCategoriesWithWordCounts(): void
    {
        $categories = $this->json('GET', '/api/categories');

        self::assertResponseStatusCodeSame(200);
        self::assertSame([
            ['code' => 'expr2', 'label' => 'Expressions 2', 'wordCount' => 1],
            ['code' => 'mots1', 'label' => 'Mots 1', 'wordCount' => 2],
            ['code' => 'vide', 'label' => 'Vide', 'wordCount' => 0],
        ], $categories);
    }

    public function testWordListShapeAndPreferredClip(): void
    {
        $page = $this->json('GET', '/api/words?category=expr2');

        self::assertResponseStatusCodeSame(200);
        self::assertSame(1, $page['total']);
        self::assertSame(1, $page['page']);
        self::assertSame(50, $page['perPage']);
        self::assertIsArray($page['items']);
        self::assertSame([
            'id' => '00000000-0000-7000-8000-000000000003',
            'french' => 'Bonjour',
            'phonetic' => 'Sba7 elkhir',
            'arabic' => 'صْباح الخير',
            'category' => 'expr2',
            'audio' => [
                'id' => 'c1',
                'url' => 'http://localhost:8090/audio/c1.mp3',
                'voice' => 'ar-MA-MounaNeural',
                'source' => 'generated',
            ],
        ], $page['items'][0]);
    }

    public function testWordWithoutClipHasNullAudio(): void
    {
        $word = $this->json('GET', '/api/words/00000000-0000-7000-8000-000000000001');

        self::assertResponseStatusCodeSame(200);
        self::assertNull($word['audio']);
    }

    public function testListFilters(): void
    {
        $withAudio = $this->json('GET', '/api/words?hasAudio=true');
        $withoutAudio = $this->json('GET', '/api/words?hasAudio=false');
        $search = $this->json('GET', '/api/words?q=BONJ');
        $arabicSearch = $this->json('GET', '/api/words?q=لا');
        $percent = $this->json('GET', '/api/words?q=%25');

        self::assertSame(1, $withAudio['total']);
        self::assertSame(2, $withoutAudio['total']);
        self::assertSame(1, $search['total']);
        self::assertSame(1, $arabicSearch['total']);
        self::assertSame(0, $percent['total'], 'Le joker % est echappe.');
    }

    public function testListPagination(): void
    {
        $page = $this->json('GET', '/api/words?page=2&perPage=2');

        self::assertSame(3, $page['total']);
        self::assertSame(2, $page['page']);
        self::assertSame(2, $page['perPage']);
        self::assertIsArray($page['items']);
        self::assertCount(1, $page['items']);
    }

    public function testListRejectsInvalidParameters(): void
    {
        $response = $this->json('GET', '/api/words?page=0&perPage=999&hasAudio=maybe');

        self::assertResponseStatusCodeSame(422);
        self::assertIsArray($response['errors']);
        self::assertSame(['hasAudio', 'page', 'perPage'], array_keys($response['errors']));
    }

    public function testRetrieveUnknownWordIs404(): void
    {
        $response = $this->json('GET', '/api/words/ghost');

        self::assertResponseStatusCodeSame(404);
        self::assertArrayHasKey('error', $response);
    }

    public function testRegisterWord(): void
    {
        $word = $this->json('POST', '/api/words', ['french' => 'Merci', 'phonetic' => 'Shokran', 'arabic' => 'شكرا', 'category' => 'mots1']);

        self::assertResponseStatusCodeSame(201);
        self::assertMatchesRegularExpression('/^[0-9a-f-]{36}$/', self::text($word['id']));
        self::assertSame('Merci', $word['french']);
        self::assertSame('mots1', $word['category']);
        self::assertNull($word['audio']);

        $fetched = $this->json('GET', '/api/words/'.self::text($word['id']));
        self::assertSame($word, $fetched);
    }

    public function testRegisterReturnsFieldErrors(): void
    {
        $response = $this->json('POST', '/api/words', ['french' => '', 'phonetic' => 'x', 'category' => 'bad code!']);

        self::assertResponseStatusCodeSame(422);
        self::assertSame(['french', 'arabic', 'category'], array_keys((array) $response['errors']));

        $unknown = $this->json('POST', '/api/words', ['french' => 'a', 'phonetic' => 'x', 'arabic' => 'y', 'category' => 'inconnue']);

        self::assertResponseStatusCodeSame(422);
        self::assertSame(['errors' => ['category' => 'Categorie inconnue.']], $unknown);
    }

    public function testRegisterRejectsDuplicateAndMalformedJson(): void
    {
        $body = ['french' => 'Oui', 'phonetic' => 'x', 'arabic' => 'إييه', 'category' => 'mots1'];
        $duplicate = $this->json('POST', '/api/words', $body);
        self::assertResponseStatusCodeSame(422);
        self::assertArrayHasKey('french', (array) $duplicate['errors']);

        $this->client->request('POST', '/api/words', server: ['CONTENT_TYPE' => 'application/json'], content: '{nope');
        self::assertResponseStatusCodeSame(422);
        self::assertArrayHasKey('body', (array) $this->decoded()['errors']);
    }

    public function testUpdateWord(): void
    {
        $word = $this->json('PUT', '/api/words/00000000-0000-7000-8000-000000000002', ['french' => 'Non merci', 'phonetic' => 'Lla shokran', 'arabic' => 'لا شكرا', 'category' => 'expr2']);

        self::assertResponseStatusCodeSame(200);
        self::assertSame('Non merci', $word['french']);
        self::assertSame('expr2', $word['category']);
    }

    public function testUpdateUnknownWordIs404AndInvalidBodyIs422(): void
    {
        $this->json('PUT', '/api/words/ghost', ['french' => 'a', 'phonetic' => 'b', 'arabic' => 'c', 'category' => 'mots1']);
        self::assertResponseStatusCodeSame(404);

        $this->json('PUT', '/api/words/00000000-0000-7000-8000-000000000002', ['french' => '']);
        self::assertResponseStatusCodeSame(422);
    }

    public function testRemoveWordAlsoRemovesItsClips(): void
    {
        $this->client->request('DELETE', '/api/words/00000000-0000-7000-8000-000000000003');

        self::assertResponseStatusCodeSame(204);
        self::assertSame('', $this->client->getResponse()->getContent());
        $this->json('GET', '/api/words/00000000-0000-7000-8000-000000000003');
        self::assertResponseStatusCodeSame(404);
        self::assertSame(0, $this->countRows('audio_clip'));
    }

    public function testRemoveUnknownWordIs404(): void
    {
        $this->json('DELETE', '/api/words/ghost');

        self::assertResponseStatusCodeSame(404);
    }

    public function testStats(): void
    {
        $stats = $this->json('GET', '/api/stats');

        self::assertSame([
            'words' => 3,
            'withAudio' => 1,
            'byCategory' => [
                ['code' => 'expr2', 'words' => 1, 'withAudio' => 1],
                ['code' => 'mots1', 'words' => 2, 'withAudio' => 0],
                ['code' => 'vide', 'words' => 0, 'withAudio' => 0],
            ],
        ], $stats);
    }

    public function testUnknownRouteAndWrongMethodUseTheErrorShape(): void
    {
        $this->json('GET', '/api/nope');
        self::assertResponseStatusCodeSame(404);
        self::assertSame(['error' => 'Ressource introuvable.'], $this->decoded());

        $this->json('PATCH', '/api/words');
        self::assertResponseStatusCodeSame(405);
        self::assertArrayHasKey('error', $this->decoded());
    }

    public function testCorsAllowsTheFrontOriginOnly(): void
    {
        $this->client->request('OPTIONS', '/api/words', server: [
            'HTTP_ORIGIN' => 'http://localhost:3060',
            'HTTP_ACCESS_CONTROL_REQUEST_METHOD' => 'POST',
            'HTTP_ACCESS_CONTROL_REQUEST_HEADERS' => 'content-type',
        ]);
        self::assertSame('http://localhost:3060', $this->client->getResponse()->headers->get('Access-Control-Allow-Origin'));

        $this->client->request('GET', '/api/health', server: ['HTTP_ORIGIN' => 'http://evil.example']);
        self::assertNull($this->client->getResponse()->headers->get('Access-Control-Allow-Origin'));
    }
}
