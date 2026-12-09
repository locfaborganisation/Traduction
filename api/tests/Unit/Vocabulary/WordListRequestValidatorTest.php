<?php

declare(strict_types=1);

namespace App\Tests\Unit\Vocabulary;

use App\Shared\Domain\Exception\ValidationFailed;
use App\Vocabulary\Domain\Word\UseCase\List\WordListRequest;
use App\Vocabulary\Domain\Word\UseCase\List\WordListRequestValidator;
use PHPUnit\Framework\TestCase;

final class WordListRequestValidatorTest extends TestCase
{
    public function testAcceptsDefaults(): void
    {
        (new WordListRequestValidator())->validate(new WordListRequest('', '', '', '1', '50'));

        $this->addToAssertionCount(1);
    }

    public function testReportsEveryInvalidField(): void
    {
        try {
            (new WordListRequestValidator())->validate(new WordListRequest('', 'a b', 'maybe', '0', '500'));
            self::fail('ValidationFailed attendue.');
        } catch (ValidationFailed $failed) {
            self::assertSame(['category', 'hasAudio', 'page', 'perPage'], array_keys($failed->errors));
        }
    }
}
