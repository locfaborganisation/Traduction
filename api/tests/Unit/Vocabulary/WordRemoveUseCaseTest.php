<?php

declare(strict_types=1);

namespace App\Tests\Unit\Vocabulary;

use App\Shared\Domain\Exception\ResourceNotFound;
use App\Shared\Domain\Identifier\WordIdentifier;
use App\Tests\Double\InMemoryWordRepository;
use App\Tests\Double\RecordingTransaction;
use App\Vocabulary\Domain\Category\ValueObject\CategoryCode;
use App\Vocabulary\Domain\Word\Entity\WordRegister;
use App\Vocabulary\Domain\Word\UseCase\Remove\Service\WordAudioCleanup;
use App\Vocabulary\Domain\Word\UseCase\Remove\WordRemoveInteractor;
use App\Vocabulary\Domain\Word\UseCase\Remove\WordRemoveRequest;
use App\Vocabulary\Domain\Word\UseCase\Remove\WordRemoveUseCaseWithTransaction;
use PHPUnit\Framework\TestCase;

final class WordRemoveUseCaseTest extends TestCase
{
    public function testRemovesWordAndItsAudioInOneTransaction(): void
    {
        $words = new InMemoryWordRepository();
        $words->register(new WordRegister(WordIdentifier::fromString('w1'), CategoryCode::fromString('mots1'), 'Oui', 'Iyyeh', 'إييه'));
        $cleanup = new class implements WordAudioCleanup {
            /** @var list<string> */
            public array $cleared = [];

            public function clear(WordIdentifier $id): void
            {
                $this->cleared[] = $id->value;
            }
        };
        $transaction = new RecordingTransaction();
        $useCase = new WordRemoveUseCaseWithTransaction(new WordRemoveInteractor($words, $cleanup), $transaction);

        $useCase->execute(new WordRemoveRequest('w1'));

        self::assertSame(0, $words->count());
        self::assertSame(['w1'], $cleanup->cleared);
        self::assertSame(1, $transaction->started);
    }

    public function testUnknownWordIsNotFoundAndNothingIsCleaned(): void
    {
        $cleanup = new class implements WordAudioCleanup {
            public bool $called = false;

            public function clear(WordIdentifier $id): void
            {
                $this->called = true;
            }
        };
        $transaction = new RecordingTransaction();
        $useCase = new WordRemoveUseCaseWithTransaction(new WordRemoveInteractor(new InMemoryWordRepository(), $cleanup), $transaction);

        try {
            $useCase->execute(new WordRemoveRequest('nope'));
            self::fail('ResourceNotFound attendue.');
        } catch (ResourceNotFound) {
            self::assertFalse($cleanup->called);
            self::assertSame(1, $transaction->rolledBack);
        }
    }
}
