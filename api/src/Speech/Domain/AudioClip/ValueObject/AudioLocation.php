<?php

declare(strict_types=1);

namespace App\Speech\Domain\AudioClip\ValueObject;

/**
 * Ou se trouve le son : un fichier stocke par l'application, ou une URL distante (clips legacy).
 */
final readonly class AudioLocation
{
    private function __construct(public string $value)
    {
    }

    public static function stored(AudioFileName $file): self
    {
        return new self($file->value);
    }

    public static function remote(string $url): self
    {
        if (!str_starts_with($url, 'https://') && !str_starts_with($url, 'http://')) {
            throw new \InvalidArgumentException('URL audio invalide.');
        }

        return new self($url);
    }

    public static function fromString(string $value): self
    {
        return str_contains($value, '://') ? self::remote($value) : self::stored(AudioFileName::fromString($value));
    }

    public function isRemote(): bool
    {
        return str_contains($this->value, '://');
    }

    public function fileName(): AudioFileName
    {
        if ($this->isRemote()) {
            throw new \LogicException('Un emplacement distant n\'a pas de fichier local.');
        }

        return AudioFileName::fromString($this->value);
    }
}
