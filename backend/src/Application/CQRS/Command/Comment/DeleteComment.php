<?php


namespace App\Application\CQRS\Command\Comment;


use App\Domain\Entity\Comment;

class DeleteComment
{

    public function __construct(
        private Comment $comment,
    )
    {
    }

    /**
     * @return Comment
     */
    public function getComment(): Comment
    {
        return $this->comment;
    }

}
