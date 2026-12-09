<?php

declare(strict_types=1);

namespace App\Speech\Domain\AudioClip\Service\Query;

use App\Shared\Domain\Identifier\WordIdentifier;
use App\Speech\Domain\AudioClip\UseCase\GenerateMissing\Model\WordToVoice;

/**
 * Le texte des mots a prononcer, vu depuis Speech.
 */
interface SpokenWordQuery
{
    public function exists(WordIdentifier $wordId): bool;

    /**
     * @throws \App\Shared\Domain\Exception\ResourceNotFound
     */
    public function arabicOf(WordIdentifier $wordId): string;

    /**
     * @return list<WordToVoice> mots sans aucun clip, dans l'ordre du vocabulaire
     */
    public function withoutAudio(int $limit): array;

    public function countWithoutAudio(): int;
}
