<?php

declare(strict_types=1);

namespace App\Vocabulary\Infrastructure\Symfony\Adapter;

use App\Shared\Domain\Identifier\WordIdentifier;
use App\Speech\Domain\AudioClip\UseCase\RemoveOfWord\ClipRemoveOfWordRequest;
use App\Speech\Domain\AudioClip\UseCase\RemoveOfWord\ClipRemoveOfWordUseCase;
use App\Vocabulary\Domain\Word\UseCase\Remove\Service\WordAudioCleanup;

/**
 * Pont Vocabulary -> Speech : la suppression d'un mot supprime ses clips.
 */
final readonly class SpeechWordAudioCleanup implements WordAudioCleanup
{
    public function __construct(private ClipRemoveOfWordUseCase $removeClips)
    {
    }

    public function clear(WordIdentifier $id): void
    {
        $this->removeClips->execute(new ClipRemoveOfWordRequest($id->value));
    }
}
