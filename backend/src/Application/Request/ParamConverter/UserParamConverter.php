<?php


namespace App\Application\Request\ParamConverter;


use App\Domain\Entity\User;
use App\Domain\Exception\EntityNotFoundException;
use App\Domain\Repository\UserRepositoryInterface;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\ParamConverter;
use Sensio\Bundle\FrameworkExtraBundle\Request\ParamConverter\ParamConverterInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class UserParamConverter implements ParamConverterInterface
{
    public function __construct(
        private UserRepositoryInterface $userRepository
    )
    {
    }

    public function apply(Request $request, ParamConverter $configuration)
    {
        $userId = $request->attributes->get('userId');

        if (empty($userId)) {
            throw new NotFoundHttpException();
        }

        try {
            $user = $this->userRepository->find($userId);
        } catch (EntityNotFoundException) {
            throw new NotFoundHttpException();
        }

        $request->attributes->set($configuration->getName(), $user);
    }

    public function supports(ParamConverter $configuration)
    {
        if (null === $configuration->getClass()) {
            return false;
        }

        return $configuration->getClass() === User::class;
    }
}
