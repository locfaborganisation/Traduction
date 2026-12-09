<?php

declare(strict_types=1);

namespace App\Vocabulary\Presentation\Mapper;

use App\Shared\Presentation\Json\AudioUrlFormatter;
use App\Vocabulary\Domain\Word\Entity\Word;
use App\Vocabulary\Domain\Word\Entity\WordAudio;
use App\Vocabulary\Domain\Word\Entity\WordRetrieve;

final readonly class WordViewModelMapper
{
    public function __construct(private AudioUrlFormatter $audioUrls)
    {
    }

    /**
     * @return array{id: string, french: string, phonetic: string, arabic: string, category: string, audio: array{id: string, url: string, voice: string, source: string}|null}
     */
    public function toArray(Word|WordRetrieve $word): array
    {
        return [
            'id' => $word->id,
            'french' => $word->french,
            'phonetic' => $word->phonetic,
            'arabic' => $word->arabic,
            'category' => $word->category,
            'audio' => null === $word->audio ? null : $this->audioToArray($word->audio),
        ];
    }

    /**
     * @return array{id: string, url: string, voice: string, source: string}
     */
    private function audioToArray(WordAudio $audio): array
    {
        return [
            'id' => $audio->id,
            'url' => $this->audioUrls->format($audio->location),
            'voice' => $audio->voice,
            'source' => $audio->source,
        ];
    }
}
