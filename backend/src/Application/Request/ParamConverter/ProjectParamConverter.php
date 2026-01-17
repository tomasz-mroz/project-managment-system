<?php


namespace App\Application\Request\ParamConverter;


// use App\Domain\Entity\Project;
// use App\Domain\Exception\EntityNotFoundException;
// use App\Domain\Repository\ProjectRepositoryInterface;
// use Sensio\Bundle\FrameworkExtraBundle\Configuration\ParamConverter;
// use Sensio\Bundle\FrameworkExtraBundle\Request\ParamConverter\ParamConverterInterface;
// use Symfony\Component\HttpFoundation\Request;
// use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class ProjectParamConverter
//    implements ParamConverterInterface
{
//     public function __construct(
//         private ProjectRepositoryInterface $projectRepository
//     )
//     {
//     }

//     public function apply(Request $request, ParamConverter $configuration)
//     {
//         $project = $request->attributes->get('projectId');

//         if (empty($project)) {
//             throw new NotFoundHttpException();
//         }

//         try {
//             $project = $this->projectRepository->find($project);
//         } catch (EntityNotFoundException) {
//             throw new NotFoundHttpException();
//         }

//         $request->attributes->set($configuration->getName(), $project);
//     }

//     public function supports(ParamConverter $configuration)
//     {
//         if (null === $configuration->getClass()) {
//             return false;
//         }

//         return $configuration->getClass() === Project::class;
//     }
}
