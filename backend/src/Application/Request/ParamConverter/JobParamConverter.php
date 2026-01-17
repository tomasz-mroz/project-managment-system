<?php


namespace App\Application\Request\ParamConverter;


use App\Domain\Entity\Job;
use App\Domain\Exception\EntityNotFoundException;
use App\Domain\Repository\JobRepositoryInterface;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\ParamConverter;
use Sensio\Bundle\FrameworkExtraBundle\Request\ParamConverter\ParamConverterInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class JobParamConverter implements ParamConverterInterface
{
    public function __construct(
        private JobRepositoryInterface $jobRepository,
    )
    {
    }

    public function apply(Request $request, ParamConverter $configuration)
    {
        $jobId = $request->attributes->get('jobId');

        if (empty($jobId)) {
            throw new NotFoundHttpException();
        }

        try {
            $job = $this->jobRepository->find($jobId);
        } catch (EntityNotFoundException) {
            throw new NotFoundHttpException();
        }

        $request->attributes->set($configuration->getName(), $job);
    }

    public function supports(ParamConverter $configuration)
    {
        if (null === $configuration->getClass()) {
            return false;
        }

        return $configuration->getClass() === Job::class;
    }
}
