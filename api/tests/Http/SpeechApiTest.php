<?php

declare(strict_types=1);

namespace App\Tests\Http;

use App\Tests\Support\DatabaseWebTestCase;
use App\Tests\Support\Mp3Sample;
use Symfony\Component\HttpFoundation\File\UploadedFile;

/**
 * Contrat HTTP de la parole : /api/voices, generate, upload, generate-missing, /audio/{fichier}.
 */
final class SpeechApiTest extends DatabaseWebTestCase
{
    private const WORD_1 = '00000000-0000-7000-8000-000000000001';
    private const WORD_2 = '00000000-0000-7000-8000-000000000002';
    private const WORD_3 = '00000000-0000-7000-8000-000000000003';

    protected function setUp(): void
    {
        parent::setUp();

        $this->insertCategory('mots1', 'Mots 1');
        $this->insertWord(self::WORD_1, 'mots1', 'Oui', 'Iyyeh', 'إييه');
        $this->insertWord(self::WORD_2, 'mots1', 'Non', 'Lla', 'لا');
        $this->insertWord(self::WORD_3, 'mots1', 'Merci', 'Shokran', 'شكرا');
    }

    public function testVoices(): void
    {
        $voices = $this->json('GET', '/api/voices');

        self::assertResponseStatusCodeSame(200);
        self::assertSame([
            ['code' => 'ar-MA-MounaNeural', 'label' => 'Mouna (féminin, marocain)', 'gender' => 'female'],
            ['code' => 'ar-MA-JamalNeural', 'label' => 'Jamal (masculin, marocain)', 'gender' => 'male'],
        ], $voices);
    }

    public function testGenerateClip(): void
    {
        $clip = $this->json('POST', '/api/words/'.self::WORD_1.'/audio/generate', ['voice' => 'ar-MA-JamalNeural']);

        self::assertResponseStatusCodeSame(201);
        self::assertSame('generated', $clip['source']);
        self::assertSame('ar-MA-JamalNeural', $clip['voice']);
        self::assertMatchesRegularExpression('#^http://localhost:8090/audio/[0-9a-f-]{36}\.mp3$#', self::text($clip['url']));
        self::assertSame([['text' => 'إييه', 'voice' => 'ar-MA-JamalNeural']], $this->synthesizer->calls);

        $word = $this->json('GET', '/api/words/'.self::WORD_1);
        self::assertSame($clip, $word['audio']);
    }

    public function testGenerateValidationAndNotFoundAndUpstreamFailure(): void
    {
        $this->json('POST', '/api/words/'.self::WORD_1.'/audio/generate', ['voice' => 'nope']);
        self::assertResponseStatusCodeSame(422);

        $this->json('POST', '/api/words/ghost/audio/generate', ['voice' => 'ar-MA-MounaNeural']);
        self::assertResponseStatusCodeSame(404);

        $this->synthesizer->fail();
        $response = $this->json('POST', '/api/words/'.self::WORD_1.'/audio/generate', ['voice' => 'ar-MA-MounaNeural']);
        self::assertResponseStatusCodeSame(502);
        self::assertArrayHasKey('error', $response);
    }

    public function testUploadRecordedClipTakesPrecedenceOverGenerated(): void
    {
        $this->json('POST', '/api/words/'.self::WORD_1.'/audio/generate', ['voice' => 'ar-MA-MounaNeural']);

        $clip = $this->upload(self::WORD_1, Mp3Sample::bytes(), 'voix.mp3');

        self::assertResponseStatusCodeSame(201);
        self::assertSame('recorded', $clip['source']);
        self::assertMatchesRegularExpression('#/audio/[0-9a-f-]{36}\.mp3$#', self::text($clip['url']));

        $word = $this->json('GET', '/api/words/'.self::WORD_1);
        self::assertSame($clip, $word['audio']);
    }

    public function testUploadValidation(): void
    {
        $this->client->request('POST', '/api/words/'.self::WORD_1.'/audio');
        self::assertResponseStatusCodeSame(422);
        self::assertArrayHasKey('file', (array) $this->decoded()['errors']);

        $this->upload(self::WORD_1, 'ceci n\'est pas un son', 'note.txt');
        self::assertResponseStatusCodeSame(422);

        $this->upload(self::WORD_1, Mp3Sample::bytes().str_repeat("\x00", 2 * 1024 * 1024), 'trop-gros.mp3');
        self::assertResponseStatusCodeSame(422);

        $this->upload('ghost', Mp3Sample::bytes(), 'voix.mp3');
        self::assertResponseStatusCodeSame(404);
    }

    public function testGenerateMissingRespectsLimitAndReportsRemaining(): void
    {
        $this->insertClip('legacy', self::WORD_3, 'https://example.org/a.mp3', '', 'legacy');

        $result = $this->json('POST', '/api/audio/generate-missing', ['voice' => 'ar-MA-MounaNeural', 'limit' => 1]);

        self::assertResponseStatusCodeSame(200);
        self::assertSame(['generated' => 1, 'failed' => 0, 'remaining' => 1], $result);
    }

    public function testGenerateMissingReportsFailures(): void
    {
        $this->synthesizer->fail();

        $result = $this->json('POST', '/api/audio/generate-missing', ['voice' => 'ar-MA-MounaNeural', 'limit' => 2]);

        self::assertResponseStatusCodeSame(200);
        self::assertSame(['generated' => 0, 'failed' => 2, 'remaining' => 3], $result);
    }

    public function testGenerateMissingValidation(): void
    {
        $response = $this->json('POST', '/api/audio/generate-missing', ['voice' => 'x', 'limit' => 'beaucoup']);

        self::assertResponseStatusCodeSame(422);
        self::assertSame(['voice', 'limit'], array_keys((array) $response['errors']));
    }

    public function testServeAudioFile(): void
    {
        $clip = $this->json('POST', '/api/words/'.self::WORD_1.'/audio/generate', ['voice' => 'ar-MA-MounaNeural']);
        $url = self::text($clip['url']);

        $this->client->request('GET', (string) parse_url($url, \PHP_URL_PATH));

        self::assertResponseStatusCodeSame(200);
        self::assertSame('audio/mpeg', $this->client->getResponse()->headers->get('Content-Type'));
    }

    public function testServeUnknownOrUnsafeFileIs404(): void
    {
        $this->json('GET', '/audio/inconnu.mp3');
        self::assertResponseStatusCodeSame(404);
        self::assertArrayHasKey('error', $this->decoded());

        $this->json('GET', '/audio/secret.php');
        self::assertResponseStatusCodeSame(404);
    }

    /**
     * @return array<mixed>
     */
    private function upload(string $wordId, string $bytes, string $name): array
    {
        $path = tempnam(sys_get_temp_dir(), 'darija-upload-');
        \assert(\is_string($path));
        file_put_contents($path, $bytes);

        $this->client->request('POST', '/api/words/'.$wordId.'/audio', files: ['file' => new UploadedFile($path, $name, null, null, true)]);

        return $this->decoded();
    }
}
