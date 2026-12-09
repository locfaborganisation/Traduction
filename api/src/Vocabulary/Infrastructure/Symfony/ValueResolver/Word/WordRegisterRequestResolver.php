<?php

declare(strict_types=1);

namespace App\Vocabulary\Infrastructure\Symfony\ValueResolver\Word;

use App\Shared\Infrastructure\Symfony\Http\JsonBodyDecoder;
use App\Vocabulary\Domain\Word\UseCase\Register\WordRegisterRequest;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Controller\ValueResolverInterface;
use Symfony\Component\HttpKernel\ControllerMetadata\ArgumentMetadata;

final readonly class WordRegisterRequestResolver implements ValueResolverInterface
{
    public function __construct(private JsonBodyDecoder $body)
    {
    }

    /**
     * @return list<WordRegisterRequest>
     */
    public function resolve(Request $request, ArgumentMetadata $argument): iterable
    {
        if (WordRegisterRequest::class !== $argument->getType()) {
            return [];
        }

        $data = $this->body->decode($request);

        return [new WordRegisterRequest(
            $this->body->string($data, 'french'),
            $this->body->string($data, 'phonetic'),
            $this->body->string($data, 'arabic'),
            $this->body->string($data, 'category'),
        )];
    }
}
