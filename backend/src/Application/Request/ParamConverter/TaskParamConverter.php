<?php


namespace App\Application\Request\ParamConverter;


use App\Domain\Entity\Task;
use App\Domain\Exception\EntityNotFoundException;
use App\Domain\Repository\TaskRepositoryInterface;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\ParamConverter;
use Sensio\Bundle\FrameworkExtraBundle\Request\ParamConverter\ParamConverterInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class TaskParamConverter implements ParamConverterInterface
{
    public function __construct(
        private TaskRepositoryInterface $taskRepository
    )
    {
    }

    public function apply(Request $request, ParamConverter $configuration)
    {
        $taskId = $request->attributes->get('taskId');


        if (empty($taskId)) {
            throw new NotFoundHttpException();
        }
        try {
            $task = $this->taskRepository->find($taskId);
        } catch (EntityNotFoundException) {
            throw new NotFoundHttpException();
        }

        $request->attributes->set($configuration->getName(), $task);
    }

    public function supports(ParamConverter $configuration)
    {
        if (null === $configuration->getClass()) {
            return false;
        }

        return $configuration->getClass() === Task::class;
    }
}
