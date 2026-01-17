<?php

namespace App\Application\CQRS\CommandHandler\Comment;

use App\Application\CQRS\Command\Comment\DeleteComment;
use App\Application\CQRS\CommandHandlerInterface;
use App\Application\Service\ChangeDetector;
use App\Application\Common\ControllerHelper;
use App\Domain\PersistenceInterface;

class DeleteCommentHandler implements CommandHandlerInterface
{
    public function __construct(
        private PersistenceInterface $persistence,
        private ChangeDetector $changeDetector,
        private ControllerHelper $controllerHelper,
    ) {
    }

    public function __invoke(DeleteComment $command)
    {
        $comment = $command->getComment();
        $this->persistence->remove($comment);
        $this->persistence->flush();
    }
}