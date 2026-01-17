<?php


namespace App\Application\Cqrs\Command\Documentation;




use App\Application\CQRS\Command\Documentation\CreateDocumentation;
use App\Domain\Entity\User;

class EditDocumentation extends CreateDocumentation
{
    public function __construct(private string $documentationId, ?User $user = null)
    {
        parent::__construct($user);

        $this->uuid = $this->documentationId;
    }

    public function getDocumentationId(): string
    {
        return $this->documentationId;
    }

    public function setDocumentationId(string $documentationId): void
    {
        $this->documentationId = $documentationId;
    }


}
