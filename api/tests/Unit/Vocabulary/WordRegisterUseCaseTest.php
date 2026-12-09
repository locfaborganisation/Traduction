<?php

declare(strict_types=1);

namespace App\Tests\Unit\Vocabulary;

use App\Shared\Domain\Exception\ValidationFailed;
use App\Tests\Double\InMemoryCategoryRepository;
use App\Tests\Double\InMemoryWordRepository;
use App\Tests\Double\RecordingTransaction;
use App\Tests\Double\SequentialIdentifierGenerator;
use App\Vocabulary\Domain\Category\ValueObject\CategoryCode;
use App\Vocabulary\Domain\Category\ValueObject\CategoryLabel;
use App\Vocabulary\Domain\Word\Service\Validation\WordFieldsValidator;
use App\Vocabulary\Domain\Word\UseCase\Register\Service\WordRegisterPresenter;
use App\Vocabulary\Domain\Word\UseCase\Register\WordRegisterInteractor;
use App\Vocabulary\Domain\Word\UseCase\Register\WordRegisterPolicyValidator;
use App\Vocabulary\Domain\Word\UseCase\Register\WordRegisterRequest;
use App\Vocabulary\Domain\Word\UseCase\Register\WordRegisterRequestValidator;
use App\Vocabulary\Domain\Word\UseCase\Register\WordRegisterResponse;
use App\Vocabulary\Domain\Word\UseCase\Register\WordRegisterUseCase;
use App\Vocabulary\Domain\Word\UseCase\Register\WordRegisterUseCaseWithPolicyValidation;
use App\Vocabulary\Domain\Word\UseCase\Register\WordRegisterUseCaseWithRequestValidation;
use App\Vocabulary\Domain\Word\UseCase\Register\WordRegisterUseCaseWithTransaction;
use PHPUnit\Framework\TestCase;

final class WordRegisterUseCaseTest extends TestCase
{
    private InMemoryWordRepository $words;
    private RecordingTransaction $transaction;
    private WordRegisterUseCase $useCase;
    private WordRegisterPresenter $presenter;
    private ?WordRegisterResponse $presented = null;

    protected function setUp(): void
    {
        $categories = new InMemoryCategoryRepository();
        $categories->ensure(CategoryCode::fromString('expr2'), CategoryLabel::forCode(CategoryCode::fromString('expr2')));

        $this->words = new InMemoryWordRepository();
        $this->transaction = new RecordingTransaction();

        $interactor = new WordRegisterInteractor(new SequentialIdentifierGenerator(), $this->words, $this->words);
        $withPolicy = new WordRegisterUseCaseWithPolicyValidation($interactor, new WordRegisterPolicyValidator($categories, $this->words));
        $withTransaction = new WordRegisterUseCaseWithTransaction($withPolicy, $this->transaction);
        $this->useCase = new WordRegisterUseCaseWithRequestValidation($withTransaction, new WordRegisterRequestValidator(new WordFieldsValidator()));

        $this->presented = null;
        $this->presenter = new class($this->presented) implements WordRegisterPresenter {
            public function __construct(private ?WordRegisterResponse &$target)
            {
            }

            public function present(WordRegisterResponse $response): void
            {
                $this->target = $response;
            }
        };
    }

    public function testRegistersWordInsideATransaction(): void
    {
        $this->useCase->execute(new WordRegisterRequest('Bonjour', 'Sba7 elkhir', 'صْباح الخير', 'expr2'), $this->presenter);

        self::assertNotNull($this->presented);
        self::assertSame('id-0001', $this->presented->word->id);
        self::assertSame('Bonjour', $this->presented->word->french);
        self::assertNull($this->presented->word->audio);
        self::assertSame(1, $this->transaction->started);
        self::assertSame(1, $this->words->count());
    }

    public function testRejectsInvalidFieldsBeforeOpeningATransaction(): void
    {
        try {
            $this->useCase->execute(new WordRegisterRequest('', 'x', str_repeat('a', 300), 'bad code!'), $this->presenter);
            self::fail('ValidationFailed attendue.');
        } catch (ValidationFailed $failed) {
            self::assertSame(['french', 'arabic', 'category'], array_keys($failed->errors));
        }

        self::assertSame(0, $this->transaction->started);
        self::assertSame(0, $this->words->count());
    }

    public function testRejectsUnknownCategory(): void
    {
        try {
            $this->useCase->execute(new WordRegisterRequest('Bonjour', 'x', 'y', 'mots1'), $this->presenter);
            self::fail('ValidationFailed attendue.');
        } catch (ValidationFailed $failed) {
            self::assertSame(['category' => 'Categorie inconnue.'], $failed->errors);
        }

        self::assertSame(1, $this->transaction->rolledBack);
    }

    public function testRejectsDuplicateInCategory(): void
    {
        $request = new WordRegisterRequest('Bonjour', 'x', 'y', 'expr2');
        $this->useCase->execute($request, $this->presenter);

        $this->expectException(ValidationFailed::class);

        $this->useCase->execute($request, $this->presenter);
    }
}
