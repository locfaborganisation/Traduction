<?php

declare(strict_types=1);

namespace App\Tests\Unit\Vocabulary;

use App\Tests\Double\InMemoryCategoryRepository;
use App\Tests\Double\InMemoryWordRepository;
use App\Tests\Double\SequentialIdentifierGenerator;
use App\Vocabulary\Domain\Word\UseCase\Import\WordImportInteractor;
use App\Vocabulary\Domain\Word\UseCase\Import\WordImportRequest;
use PHPUnit\Framework\TestCase;

final class WordImportUseCaseTest extends TestCase
{
    public function testImportIsIdempotentAndComputesCategoryLabel(): void
    {
        $categories = new InMemoryCategoryRepository();
        $words = new InMemoryWordRepository();
        $useCase = new WordImportInteractor(new SequentialIdentifierGenerator(), $categories, $words, $words);
        $request = new WordImportRequest('verbA-I', 'Acheter', 'Shra', 'شْرَى');

        $first = $useCase->execute($request);
        $second = $useCase->execute($request);

        self::assertTrue($first->created);
        self::assertFalse($second->created);
        self::assertTrue($first->id->equals($second->id));
        self::assertSame(1, $words->count());
        self::assertSame(['verbA-I' => 'Verbes A-I'], $categories->labels);
    }
}
