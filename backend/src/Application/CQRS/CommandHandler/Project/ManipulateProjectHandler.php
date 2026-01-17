<?php

namespace App\Application\CQRS\CommandHandler\Project;

use App\Application\CQRS\Command\Project\CreateProject;
use App\Application\CQRS\Command\Project\EditProject;
use App\Application\CQRS\CommandHandlerInterface;
use App\Domain\Entity\Project;
use App\Domain\PersistenceInterface;
use DateTime;
use Doctrine\Common\Collections\ArrayCollection;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
class ManipulateProjectHandler implements CommandHandlerInterface
{
    public function __construct(
        private PersistenceInterface $persistence,
//        private DictionaryRepositoryInterface $dictionaryRepository,
    )
    {
    }

    public function __invoke(CreateProject|EditProject $command)
    {
        if ($command instanceof EditProject) {
//            $project = $command->getProject();
//            $project->setUpdatedAt(new DateTime());
//            $project->getProjectUsers()->clear();
//            if ($command->getProjectUsers() !== null) {
//                foreach ($command->getProjectUsers() as $user) {
//                    $project->getProjectUsers()->add($user);
//                }
//            }

        } else {
            $project = new Project();
            $project->setUuid($command->getUuid());
//            $status = $this->dictionaryRepository->findOne(Dictionary::PROJECT_STATUS, Dictionary::PROJECT_STATUS_NEW);
//            $project->setStatus($status);
//            $project->setCreatedBy($command->getUser());
//            $project->setCreatedAt(new DateTime());
//            if (method_exists($project, 'setProjectUsers')) {
//                $project->setProjectUsers(new ArrayCollection());
//            }
        }
        $project->setName($command->getName());
        $project->setDescription($command->getDescription());
        $project->setPriority($command->getPriority());
        $project->setStatus($command->getStatus());
        $project->setStartDate($command->getStartDate());
        $project->setEndDate($command->getEndDate());


//        if ($command->getProjectUsers() !== null) {
//            foreach ($command->getProjectUsers() as $user) {
//                $project->getProjectUsers()->add($user);
//            }
//        }
        $this->persistence->persist($project);
        $this->persistence->flush();
    }
}
