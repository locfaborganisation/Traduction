<?php

declare(strict_types=1);

namespace App\Speech\Infrastructure\Symfony\ValueResolver\AudioClip;

use App\Shared\Infrastructure\Symfony\Http\RouteParameter;
use App\Speech\Domain\AudioClip\UseCase\RetrieveFile\AudioFileRetrieveRequest;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Controller\ValueResolverInterface;
use Symfony\Component\HttpKernel\ControllerMetadata\ArgumentMetadata;

final readonly class AudioFileRetrieveRequestResolver implements ValueResolverInterface
{
    /**
     * @return list<AudioFileRetrieveRequest>
     */
    public function resolve(Request $request, ArgumentMetadata $argument): iterable
    {
        if (AudioFileRetrieveRequest::class !== $argument->getType()) {
            return [];
        }

        return [new AudioFileRetrieveRequest(RouteParameter::string($request, 'file'))];
    }
}
