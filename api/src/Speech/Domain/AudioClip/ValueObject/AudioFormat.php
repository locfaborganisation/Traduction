<?php

declare(strict_types=1);

namespace App\Speech\Domain\AudioClip\ValueObject;

enum AudioFormat: string
{
    case Mp3 = 'mp3';
    case Webm = 'webm';
    case Ogg = 'ogg';
    case Wav = 'wav';

    public function extension(): string
    {
        return $this->value;
    }

    public function mimeType(): string
    {
        return match ($this) {
            self::Mp3 => 'audio/mpeg',
            self::Webm => 'audio/webm',
            self::Ogg => 'audio/ogg',
            self::Wav => 'audio/wav',
        };
    }

    /**
     * Reconnait un type MIME (parametres type ";codecs=opus" ignores). Plusieurs alias existent
     * pour un meme format (un WebM audio seul est parfois detecte comme video/webm).
     */
    public static function tryFromMimeType(string $mimeType): ?self
    {
        $base = strtolower(trim(explode(';', $mimeType)[0]));

        return match ($base) {
            'audio/mpeg', 'audio/mp3' => self::Mp3,
            'audio/webm', 'video/webm' => self::Webm,
            'audio/ogg', 'application/ogg', 'video/ogg' => self::Ogg,
            'audio/wav', 'audio/x-wav', 'audio/wave', 'audio/vnd.wave' => self::Wav,
            default => null,
        };
    }
}
