<?php

declare(strict_types=1);

namespace App\Shared\Infrastructure\Symfony\Http;

use App\Shared\Domain\Exception\ValidationFailed;
use Symfony\Component\HttpFoundation\Request;

final readonly class JsonBodyDecoder
{
    /**
     * @return array<string, mixed>
     */
    public function decode(Request $request): array
    {
        $content = $request->getContent();
        if ('' === $content) {
            return [];
        }

        try {
            $decoded = json_decode($content, true, 8, \JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            throw new ValidationFailed(['body' => 'Le corps de la requete doit etre un JSON valide.']);
        }

        if (!\is_array($decoded) || array_is_list($decoded) && [] !== $decoded) {
            throw new ValidationFailed(['body' => 'Le corps de la requete doit etre un objet JSON.']);
        }

        /** @var array<string, mixed> $decoded */
        return $decoded;
    }

    /**
     * @param array<string, mixed> $data
     */
    public function string(array $data, string $key): string
    {
        $value = $data[$key] ?? '';

        return \is_string($value) ? trim($value) : '';
    }
}
