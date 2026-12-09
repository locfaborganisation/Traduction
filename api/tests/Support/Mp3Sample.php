<?php

declare(strict_types=1);

namespace App\Tests\Support;

/**
 * Un tout petit MP3 synthetique (en-tete ID3v2 + trames MPEG silencieuses), reconnu comme audio/mpeg.
 */
final readonly class Mp3Sample
{
    public static function bytes(): string
    {
        $id3 = 'ID3'."\x03\x00\x00\x00\x00\x00\x00";
        // Trame MPEG-1 Layer III, 128 kbit/s, 44,1 kHz : 417 octets.
        $frame = "\xFF\xFB\x90\x00".str_repeat("\x00", 413);

        return $id3.$frame.$frame.$frame;
    }
}
