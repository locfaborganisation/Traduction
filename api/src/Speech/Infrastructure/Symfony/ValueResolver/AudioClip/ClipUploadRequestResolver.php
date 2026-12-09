<?php

declare(strict_types=1);

namespace App\Speech\Infrastructure\Symfony\ValueResolver\AudioClip;

use App\Shared\Domain\Exception\ValidationFailed;
use App\Shared\Infrastructure\Symfony\Http\RouteParameter;
use App\Speech\Domain\AudioClip\UseCase\Upload\ClipUploadRequest;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Controller\ValueResolverInterface;
use Symfony\Component\HttpKernel\ControllerMetadata\ArgumentMetadata;

final readonly class ClipUploadRequestResolver implements ValueResolverInterface
{
    /**
     * @return list<ClipUploadRequest>
     */
    public function resolve(Request $request, ArgumentMetadata $argument): iterable
    {
        if (ClipUploadRequest::class !== $argument->getType()) {
            return [];
        }

        $file = $request->files->get('file');
        if (!$file instanceof UploadedFile) {
            // PHP vide $_FILES quand le corps depasse post_max_size : le fichier est alors trop gros, pas absent.
            throw new ValidationFailed(['file' => $request->server->getInt('CONTENT_LENGTH') > 0 && [] === $request->request->all() ? 'Fichier trop volumineux (2 Mo maximum) ou champ "file" manquant.' : 'Champ "file" manquant (multipart/form-data attendu).']);
        }

        if (!$file->isValid()) {
            throw new ValidationFailed(['file' => \UPLOAD_ERR_INI_SIZE === $file->getError() || \UPLOAD_ERR_FORM_SIZE === $file->getError() ? 'Fichier trop volumineux (2 Mo maximum).' : 'Envoi du fichier incomplet.']);
        }

        $bytes = file_get_contents($file->getPathname());

        return [new ClipUploadRequest(
            RouteParameter::string($request, 'id'),
            false === $bytes ? '' : $bytes,
            $file->getMimeType() ?? '',
        )];
    }
}
