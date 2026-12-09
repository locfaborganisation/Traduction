<?php

declare(strict_types=1);

namespace App\Vocabulary\Infrastructure\Symfony\ValueResolver\Word;

use App\Shared\Infrastructure\Symfony\Http\RouteParameter;
use App\Vocabulary\Domain\Word\UseCase\Remove\WordRemoveRequest;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Controller\ValueResolverInterface;
use Symfony\Component\HttpKernel\ControllerMetadata\ArgumentMetadata;

final readonly class WordRemoveRequestResolver implements ValueResolverInterface
{
    /**
     * @return list<WordRemoveRequest>
     */
    public function resolve(Request $request, ArgumentMetadata $argument): iterable
    {
        if (WordRemoveRequest::class !== $argument->getType()) {
            return [];
        }

        return [new WordRemoveRequest(RouteParameter::string($request, 'id'))];
    }
}
