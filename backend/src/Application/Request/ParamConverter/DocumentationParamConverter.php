<?php


namespace App\Application\Request\ParamConverter;


use App\Domain\Entity\Documentation;
use App\Domain\Exception\EntityNotFoundException;
use App\Domain\Repository\DocumentationRepositoryInterface;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\ParamConverter;
use Sensio\Bundle\FrameworkExtraBundle\Request\ParamConverter\ParamConverterInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class DocumentationParamConverter implements ParamConverterInterface
{
    public function __construct(
        private DocumentationRepositoryInterface $documentationRepository
    )
    {
    }

    public function apply(Request $request, ParamConverter $configuration)
    {
        $documentationId = $request->attributes->get('documentationId');


        if (empty($documentationId)) {
            throw new NotFoundHttpException();
        }
        try {
            $documentation = $this->documentationRepository->find($documentationId);
        } catch (EntityNotFoundException) {
            throw new NotFoundHttpException();
        }

        $request->attributes->set($configuration->getName(), $documentation);
    }

    public function supports(ParamConverter $configuration)
    {
        if (null === $configuration->getClass()) {
            return false;
        }

        return $configuration->getClass() === Documentation::class;
    }
}
