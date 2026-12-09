<?php

declare(strict_types=1);

namespace App\Tests\Double;

use App\Shared\Domain\Exception\ResourceNotFound;
use App\Shared\Domain\Identifier\WordIdentifier;
use App\Speech\Domain\AudioClip\Service\Query\SpokenWordQuery;
use App\Speech\Domain\AudioClip\UseCase\GenerateMissing\Model\WordToVoice;

final class InMemorySpokenWordQuery implements SpokenWordQuery
{
    /** @var array<string, string> arabe par identifiant de mot */
    private array $words = [];

    public function __construct(private readonly InMemoryAudioClipRepository $clips)
    {
    }

    public function add(string $id, string $arabic): void
    {
        $this->words[$id] = $arabic;
    }

    public function exists(WordIdentifier $wordId): bool
    {
        return isset($this->words[$wordId->value]);
    }

    public function arabicOf(WordIdentifier $wordId): string
    {
        return $this->words[$wordId->value] ?? throw ResourceNotFound::word($wordId->value);
    }

    public function withoutAudio(int $limit): array
    {
        $missing = [];
        foreach ($this->words as $id => $arabic) {
            $wordId = WordIdentifier::fromString($id);
            if (!$this->clips->hasClipFor($wordId)) {
                $missing[] = new WordToVoice($wordId, $arabic);
            }
        }

        return \array_slice($missing, 0, $limit);
    }

    public function countWithoutAudio(): int
    {
        return \count($this->withoutAudio(\PHP_INT_MAX));
    }
}
