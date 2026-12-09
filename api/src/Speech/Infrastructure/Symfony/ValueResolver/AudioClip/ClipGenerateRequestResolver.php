<?php

declare(strict_types=1);

namespace App\Speech\Infrastructure\Symfony\ValueResolver\AudioClip;

use App\Shared\Infrastructure\Symfony\Http\JsonBodyDecoder;
use App\Shared\Infrastructure\Symfony\Http\RouteParameter;
use App\Speech\Domain\AudioClip\UseCase\Generate\ClipGenerateRequest;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Controller\ValueResolverInterface;
use Symfony\Component\HttpKernel\ControllerMetadata\ArgumentMetadata;

final readonly class ClipGenerateRequestResolver implements ValueResolverInterface
{
    public function __construct(private JsonBodyDecoder $body)
    {
    }

    /**
     * @return list<ClipGenerateRequest>
     */
    public function resolve(Request $request, ArgumentMetadata $argument): iterable
    {
        if (ClipGenerateRequest::class !== $argument->getType()) {
            return [];
        }

        $data = $this->body->decode($request);

        return [new ClipGenerateRequest(
            RouteParameter::string($request, 'id'),
            $this->body->string($data, 'voice'),
        )];
    }
}
