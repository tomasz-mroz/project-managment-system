<?php

namespace App\Application\CQRS\CommandHandler\Documentation;

use App\Application\CQRS\Command\Documentation\CreateDocumentation;
use App\Application\CQRS\Command\Documentation\EditDocumentation;
use App\Application\CQRS\CommandHandlerInterface;
use App\Domain\Entity\Documentation;
use App\Domain\PersistenceInterface;
use DateTime;
use Doctrine\Common\Collections\ArrayCollection;

class ManipulateDocumentationHandler implements CommandHandlerInterface
{
    public function __construct(
        private PersistenceInterface $persistence,
        private DictionaryRepositoryInterface $dictionaryRepository,
    )
    {
    }

    public function __invoke(CreateDocumentation|EditDocumentation $command)
    {
        if ($command instanceof EditDocumentation) {
            $documentation = $command->getDocumentation();
            $documentation->setUpdatedAt(new DateTime());
            $documentation->getDocumentationTasks()->clear();
            if ($command->getDocumentationTasks() !== null) {
                foreach ($command->getDocumentationTasks() as $task) {
                    $documentation->getDocumentationTasks()->add($task);
                }
            }

        } else {
            $documentation = new Documentation();
            $documentation->setUuid($command->getUuid());
            $documentation = $this->dictionaryRepository->findOne(Dictionary::DOCUMENTATION_STATUS, Dictionary::DOCUMENTATION_STATUS_NEW);
            $documentation->setStatus($status);
            $documentation->setCreatedBy($command->getUser());
            $documentation->setCreatedAt(new DateTime());
            if (method_exists($documentation, 'setDocumentationTasks')) {
                $documentation->setDocumentationTasks(new ArrayCollection());
            }
        }
        $documentation->setDocumentationName($command->getDocumentationName());
        $documentation->setDocumentationDescription($command->getDocumentationDescription());
        if ($command->getDocumentationTasks() !== null) {
            foreach ($command->getDocumentationTaskss() as $task) {
                $documentation->getDocumentationTaskss()->add($task);
            }
        }
        $this->persistence->persist($documentation);
        $this->persistence->flush();
    }
}
