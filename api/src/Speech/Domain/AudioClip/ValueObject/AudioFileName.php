<?php

declare(strict_types=1);

namespace App\Speech\Domain\AudioClip\ValueObject;

use App\Shared\Domain\Exception\ResourceNotFound;

/**
 * Nom d'un fichier audio stocke : restreint a un jeu de caracteres sur, jamais un chemin.
 */
final readonly class AudioFileName
{
    private function __construct(public string $value)
    {
    }

    public static function fromString(string $value): self
    {
        if (1 !== preg_match('/^[A-Za-z0-9-]{1,64}\.(mp3|webm|ogg|wav)$/', $value)) {
            throw ResourceNotFound::audioFile($value);
        }

        return new self($value);
    }

    public static function forClip(AudioClipIdentifier $clip, AudioFormat $format): self
    {
        return self::fromString(\sprintf('%s.%s', $clip->value, $format->extension()));
    }

    public function format(): AudioFormat
    {
        return AudioFormat::from(pathinfo($this->value, \PATHINFO_EXTENSION));
    }
}
