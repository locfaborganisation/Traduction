<?php

declare(strict_types=1);

namespace App\Tests\Unit\Speech;

use App\Shared\Domain\Exception\ResourceNotFound;
use App\Shared\Domain\Exception\ValidationFailed;
use App\Shared\Domain\Identifier\WordIdentifier;
use App\Speech\Domain\AudioClip\Exception\SpeechSynthesisFailed;
use App\Speech\Domain\AudioClip\UseCase\Generate\ClipGenerateInteractor;
use App\Speech\Domain\AudioClip\UseCase\Generate\ClipGenerateRequest;
use App\Speech\Domain\AudioClip\UseCase\Generate\ClipGenerateRequestValidator;
use App\Speech\Domain\AudioClip\UseCase\Generate\ClipGenerateResponse;
use App\Speech\Domain\AudioClip\UseCase\Generate\ClipGenerateUseCase;
use App\Speech\Domain\AudioClip\UseCase\Generate\ClipGenerateUseCaseWithRequestValidation;
use App\Speech\Domain\AudioClip\UseCase\Generate\ClipGenerateUseCaseWithTransaction;
use App\Speech\Domain\AudioClip\UseCase\Generate\Service\ClipGeneratePresenter;
use App\Speech\Domain\AudioClip\UseCase\GenerateMissing\ClipGenerateMissingInteractor;
use App\Speech\Domain\AudioClip\UseCase\GenerateMissing\ClipGenerateMissingRequest;
use App\Speech\Domain\AudioClip\UseCase\GenerateMissing\ClipGenerateMissingRequestValidator;
use App\Speech\Domain\AudioClip\UseCase\GenerateMissing\ClipGenerateMissingResponse;
use App\Speech\Domain\AudioClip\UseCase\GenerateMissing\ClipGenerateMissingUseCaseWithRequestValidation;
use App\Speech\Domain\AudioClip\UseCase\GenerateMissing\Service\ClipGenerateMissingPresenter;
use App\Speech\Domain\AudioClip\UseCase\RegisterLegacy\ClipRegisterLegacyInteractor;
use App\Speech\Domain\AudioClip\UseCase\RegisterLegacy\ClipRegisterLegacyRequest;
use App\Speech\Domain\AudioClip\UseCase\RemoveOfWord\ClipRemoveOfWordInteractor;
use App\Speech\Domain\AudioClip\UseCase\RemoveOfWord\ClipRemoveOfWordRequest;
use App\Speech\Domain\AudioClip\UseCase\Upload\ClipUploadInteractor;
use App\Speech\Domain\AudioClip\UseCase\Upload\ClipUploadRequest;
use App\Speech\Domain\AudioClip\UseCase\Upload\ClipUploadRequestValidator;
use App\Speech\Domain\AudioClip\UseCase\Upload\ClipUploadResponse;
use App\Speech\Domain\AudioClip\UseCase\Upload\ClipUploadUseCaseWithRequestValidation;
use App\Speech\Domain\AudioClip\UseCase\Upload\Service\ClipUploadPresenter;
use App\Speech\Domain\AudioClip\ValueObject\AudioSource;
use App\Tests\Double\FixedClock;
use App\Tests\Double\InMemoryAudioClipRepository;
use App\Tests\Double\InMemoryAudioStorage;
use App\Tests\Double\InMemorySpeechSynthesizer;
use App\Tests\Double\InMemorySpokenWordQuery;
use App\Tests\Double\RecordingTransaction;
use App\Tests\Double\SequentialIdentifierGenerator;
use App\Tests\Support\Mp3Sample;
use PHPUnit\Framework\TestCase;

final class ClipUseCasesTest extends TestCase
{
    private InMemoryAudioClipRepository $clips;
    private InMemoryAudioStorage $storage;
    private InMemorySpeechSynthesizer $synthesizer;
    private InMemorySpokenWordQuery $words;
    private RecordingTransaction $transaction;
    private SequentialIdentifierGenerator $identifiers;
    private FixedClock $clock;

    protected function setUp(): void
    {
        $this->clips = new InMemoryAudioClipRepository();
        $this->storage = new InMemoryAudioStorage();
        $this->synthesizer = new InMemorySpeechSynthesizer();
        $this->words = new InMemorySpokenWordQuery($this->clips);
        $this->transaction = new RecordingTransaction();
        $this->identifiers = new SequentialIdentifierGenerator();
        $this->clock = new FixedClock();
        $this->words->add('w1', 'صباح الخير');
    }

    public function testGenerateStoresFileAndRegistersGeneratedClip(): void
    {
        $presented = $this->generate(new ClipGenerateRequest('w1', 'ar-MA-MounaNeural'));

        self::assertSame(AudioSource::Generated, $presented->clip->source);
        self::assertSame('ar-MA-MounaNeural', $presented->clip->voice);
        self::assertTrue($this->storage->has('id-0001.mp3'));
        self::assertCount(1, $this->clips->clips);
        self::assertSame([['text' => 'صباح الخير', 'voice' => 'ar-MA-MounaNeural']], $this->synthesizer->calls);
        self::assertSame(1, $this->transaction->started);
    }

    public function testGenerateWithUnknownVoiceIsRejectedWithoutCallingTheSynthesizer(): void
    {
        try {
            $this->generate(new ClipGenerateRequest('w1', 'fr-FR-Someone'));
            self::fail('ValidationFailed attendue.');
        } catch (ValidationFailed $failed) {
            self::assertArrayHasKey('voice', $failed->errors);
        }

        self::assertSame([], $this->synthesizer->calls);
    }

    public function testGenerateForUnknownWordIsNotFound(): void
    {
        $this->expectException(ResourceNotFound::class);

        $this->generate(new ClipGenerateRequest('ghost', 'ar-MA-JamalNeural'));
    }

    public function testSynthesisFailureLeavesNoFileNorClip(): void
    {
        $this->synthesizer->fail();

        try {
            $this->generate(new ClipGenerateRequest('w1', 'ar-MA-MounaNeural'));
            self::fail('SpeechSynthesisFailed attendue.');
        } catch (SpeechSynthesisFailed) {
            self::assertSame(0, $this->storage->count());
            self::assertSame([], $this->clips->clips);
            self::assertSame(1, $this->transaction->rolledBack);
        }
    }

    public function testUploadRegistersRecordedClip(): void
    {
        $response = $this->upload(new ClipUploadRequest('w1', Mp3Sample::bytes(), 'audio/mpeg'));

        self::assertSame(AudioSource::Recorded, $response->clip->source);
        self::assertSame('', $response->clip->voice);
        self::assertTrue($this->storage->has('id-0001.mp3'));
    }

    public function testUploadRejectsOversizedEmptyAndUnsupportedFiles(): void
    {
        $cases = [
            new ClipUploadRequest('w1', str_repeat('a', ClipUploadRequestValidator::MAX_BYTES + 1), 'audio/mpeg'),
            new ClipUploadRequest('w1', '', 'audio/mpeg'),
            new ClipUploadRequest('w1', 'x', 'application/pdf'),
        ];

        foreach ($cases as $request) {
            try {
                $this->upload($request);
                self::fail('ValidationFailed attendue.');
            } catch (ValidationFailed $failed) {
                self::assertArrayHasKey('file', $failed->errors);
            }
        }

        self::assertSame(0, $this->storage->count());
    }

    public function testUploadForUnknownWordIsNotFound(): void
    {
        $this->expectException(ResourceNotFound::class);

        $this->upload(new ClipUploadRequest('ghost', Mp3Sample::bytes(), 'audio/mpeg'));
    }

    public function testGenerateMissingCountsGeneratedFailedAndRemaining(): void
    {
        $this->words->add('w2', 'ب');
        $this->words->add('w3', 'ج');
        $this->words->add('w4', 'د');
        $this->synthesizer->failFor('ب');

        $result = $this->generateMissing(new ClipGenerateMissingRequest('ar-MA-MounaNeural', 3));

        self::assertSame(2, $result->generated);
        self::assertSame(1, $result->failed);
        // w2 (echec) et w4 (hors limite) restent sans audio.
        self::assertSame(2, $result->remaining);
    }

    public function testGenerateMissingValidatesLimit(): void
    {
        $this->expectException(ValidationFailed::class);

        $this->generateMissing(new ClipGenerateMissingRequest('ar-MA-MounaNeural', 0));
    }

    public function testLegacyRegistrationIsIdempotent(): void
    {
        $useCase = new ClipRegisterLegacyInteractor($this->identifiers, $this->clock, $this->clips, $this->clips);
        $request = new ClipRegisterLegacyRequest('w1', 'https://example.org/a.mp3');

        $useCase->execute($request);
        $useCase->execute($request);

        self::assertCount(1, $this->clips->clips);
        self::assertSame(AudioSource::Legacy, $this->clips->clips[0]->source);
        self::assertTrue($this->clips->clips[0]->location->isRemote());
    }

    public function testRemovingAWordClipsDeletesStoredFilesButNotRemoteOnes(): void
    {
        $this->upload(new ClipUploadRequest('w1', Mp3Sample::bytes(), 'audio/mpeg'));
        (new ClipRegisterLegacyInteractor($this->identifiers, $this->clock, $this->clips, $this->clips))
            ->execute(new ClipRegisterLegacyRequest('w1', 'https://example.org/a.mp3'));

        (new ClipRemoveOfWordInteractor($this->clips, $this->storage))->execute(new ClipRemoveOfWordRequest('w1'));

        self::assertSame([], $this->clips->clips);
        self::assertSame(0, $this->storage->count());
        self::assertFalse($this->clips->hasClipFor(WordIdentifier::fromString('w1')));
    }

    private function generateUseCase(): ClipGenerateUseCase
    {
        $interactor = new ClipGenerateInteractor($this->identifiers, $this->clock, $this->words, $this->synthesizer, $this->storage, $this->clips);

        return new ClipGenerateUseCaseWithRequestValidation(
            new ClipGenerateUseCaseWithTransaction($interactor, $this->transaction),
            new ClipGenerateRequestValidator(),
        );
    }

    private function generate(ClipGenerateRequest $request): ClipGenerateResponse
    {
        $presenter = new class implements ClipGeneratePresenter {
            public ?ClipGenerateResponse $response = null;

            public function present(ClipGenerateResponse $response): void
            {
                $this->response = $response;
            }
        };
        $this->generateUseCase()->execute($request, $presenter);

        return $presenter->response ?? throw new \LogicException('Rien presente.');
    }

    private function upload(ClipUploadRequest $request): ClipUploadResponse
    {
        $presenter = new class implements ClipUploadPresenter {
            public ?ClipUploadResponse $response = null;

            public function present(ClipUploadResponse $response): void
            {
                $this->response = $response;
            }
        };

        $useCase = new ClipUploadUseCaseWithRequestValidation(
            new ClipUploadInteractor($this->identifiers, $this->clock, $this->words, $this->storage, $this->clips),
            new ClipUploadRequestValidator(),
        );
        $useCase->execute($request, $presenter);

        return $presenter->response ?? throw new \LogicException('Rien presente.');
    }

    private function generateMissing(ClipGenerateMissingRequest $request): ClipGenerateMissingResponse
    {
        $presenter = new class implements ClipGenerateMissingPresenter {
            public ?ClipGenerateMissingResponse $response = null;

            public function present(ClipGenerateMissingResponse $response): void
            {
                $this->response = $response;
            }
        };

        $useCase = new ClipGenerateMissingUseCaseWithRequestValidation(
            new ClipGenerateMissingInteractor($this->words, $this->generateUseCase()),
            new ClipGenerateMissingRequestValidator(),
        );
        $useCase->execute($request, $presenter);

        return $presenter->response ?? throw new \LogicException('Rien presente.');
    }
}
