<?php

declare(strict_types=1);

namespace App\Speech\Domain\AudioClip\UseCase\Upload;

use App\Shared\Domain\Exception\ValidationFailed;
use App\Speech\Domain\AudioClip\ValueObject\AudioFormat;

final readonly class ClipUploadRequestValidator
{
    public const int MAX_BYTES = 2 * 1024 * 1024;

    /**
     * @throws ValidationFailed
     */
    public function validate(ClipUploadRequest $request): void
    {
        $size = \strlen($request->bytes);

        if (0 === $size) {
            throw new ValidationFailed(['file' => 'Fichier audio manquant ou vide.']);
        }

        if ($size > self::MAX_BYTES) {
            throw new ValidationFailed(['file' => 'Fichier trop volumineux (2 Mo maximum).']);
        }

        if (null === AudioFormat::tryFromMimeType($request->mimeType)) {
            throw new ValidationFailed(['file' => 'Format non supporte (webm, ogg, mp3 ou wav attendu).']);
        }
    }
}
