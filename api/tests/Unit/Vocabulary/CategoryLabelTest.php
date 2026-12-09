<?php

declare(strict_types=1);

namespace App\Tests\Unit\Vocabulary;

use App\Vocabulary\Domain\Category\ValueObject\CategoryCode;
use App\Vocabulary\Domain\Category\ValueObject\CategoryLabel;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class CategoryLabelTest extends TestCase
{
    /**
     * @return iterable<string, array{string, string}>
     */
    public static function codes(): iterable
    {
        yield 'mots numerotes' => ['mots1', 'Mots 1'];
        yield 'expressions' => ['expr', 'Expressions'];
        yield 'expressions numerotees' => ['expr2', 'Expressions 2'];
        yield 'verbes par plage' => ['verbA-I', 'Verbes A-I'];
        yield 'verbes autre plage' => ['verbS-T', 'Verbes S-T'];
        yield 'dates' => ['d-m-y', 'Jours, mois, années'];
        yield 'comparatifs' => ['compar', 'Comparatifs'];
        yield 'interrogatifs' => ['interrog', 'Interrogatifs'];
        yield 'sons' => ['son', 'Sons'];
        yield 'code inconnu' => ['famille', 'Famille'];
    }

    #[DataProvider('codes')]
    public function testLabelIsComputedFromCode(string $code, string $expected): void
    {
        self::assertSame($expected, CategoryLabel::forCode(CategoryCode::fromString($code))->value);
    }

    public function testRejectsInvalidCode(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        CategoryCode::fromString('../etc');
    }
}
