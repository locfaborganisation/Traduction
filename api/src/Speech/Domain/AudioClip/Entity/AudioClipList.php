<?php

declare(strict_types=1);

namespace App\Speech\Domain\AudioClip\Entity;

/**
 * Les clips d'un mot. Porte la regle de preference : recorded > generated > legacy,
 * puis le plus recent a priorite egale.
 */
final readonly class AudioClipList
{
    /**
     * @param list<AudioClip> $clips
     */
    public function __construct(private array $clips)
    {
    }

    public function isEmpty(): bool
    {
        return [] === $this->clips;
    }

    /**
     * @throws \LogicException si la liste est vide : tester isEmpty() avant
     */
    public function preferred(): AudioClip
    {
        $clips = $this->clips;
        if ([] === $clips) {
            throw new \LogicException('Aucun clip disponible.');
        }

        usort($clips, static fn (AudioClip $a, AudioClip $b): int => [$b->source->priority(), $b->createdAt, $b->id->value]
            <=> [$a->source->priority(), $a->createdAt, $a->id->value]);

        return $clips[0];
    }
}
