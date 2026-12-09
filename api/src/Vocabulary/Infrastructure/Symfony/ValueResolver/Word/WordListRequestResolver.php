<?php

declare(strict_types=1);

namespace App\Vocabulary\Infrastructure\Symfony\ValueResolver\Word;

use App\Vocabulary\Domain\Word\UseCase\List\WordListRequest;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Controller\ValueResolverInterface;
use Symfony\Component\HttpKernel\ControllerMetadata\ArgumentMetadata;

final readonly class WordListRequestResolver implements ValueResolverInterface
{
    /**
     * @return list<WordListRequest>
     */
    public function resolve(Request $request, ArgumentMetadata $argument): iterable
    {
        if (WordListRequest::class !== $argument->getType()) {
            return [];
        }

        $query = $request->query->all();

        return [new WordListRequest(
            $this->text($query, 'q', ''),
            $this->text($query, 'category', ''),
            $this->text($query, 'hasAudio', ''),
            $this->text($query, 'page', '1'),
            $this->text($query, 'perPage', '50'),
        )];
    }

    /**
     * @param array<string, mixed> $query
     */
    private function text(array $query, string $key, string $default): string
    {
        $value = $query[$key] ?? $default;

        return \is_string($value) ? trim($value) : $default;
    }
}
