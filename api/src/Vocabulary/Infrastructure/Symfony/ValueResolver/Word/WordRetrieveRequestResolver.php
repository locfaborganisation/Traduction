<?php

declare(strict_types=1);

namespace App\Vocabulary\Infrastructure\Symfony\ValueResolver\Word;

use App\Shared\Infrastructure\Symfony\Http\RouteParameter;
use App\Vocabulary\Domain\Word\UseCase\Retrieve\WordRetrieveRequest;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Controller\ValueResolverInterface;
use Symfony\Component\HttpKernel\ControllerMetadata\ArgumentMetadata;

final readonly class WordRetrieveRequestResolver implements ValueResolverInterface
{
    /**
     * @return list<WordRetrieveRequest>
     */
    public function resolve(Request $request, ArgumentMetadata $argument): iterable
    {
        if (WordRetrieveRequest::class !== $argument->getType()) {
            return [];
        }

        return [new WordRetrieveRequest(RouteParameter::string($request, 'id'))];
    }
}
