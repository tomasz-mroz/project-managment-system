<?php


namespace App\Application\CQRS\CommandHandler\Comment;


use App\Application\CQRS\Command\Comment\CreateComment;
use App\Application\CQRS\CommandHandlerInterface;
use App\Domain\Entity\Comment;
use App\Domain\PersistenceInterface;
use DateTime;

class CreateCommentHandler implements CommandHandlerInterface
{

    public function __construct(
        private PersistenceInterface $persistence,
    )
    {
    }

    public function __invoke(CreateComment $command)
    {
        $comment = new Comment();

        $comment->setUuid($command->getUuid());
        $comment->setData($command->getData());
        $comment->setContent($command->getContent());
        $comment->setCreatedBy($command->getUser());
        $comment->setCreatedAt(new DateTime());


        $this->persistence->persist($comment);
        $this->persistence->flush();
    }
}
