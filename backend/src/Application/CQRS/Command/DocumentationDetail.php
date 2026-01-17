<?php


namespace App\Application\CQRS\Command;


use Symfony\Component\Validator\Constraints as Assert;

class DocumentationDetail
{
    /**
     * @var string|null
     * @Assert\NotBlank(message="any.not_blank")
     */
    private ?string $documentationDetailUuid = null;
    /**
     * @var string|null
     * @Assert\NotBlank(message="any.not_blank")
     */
    private ?string $documentationDetailType = null;
    /**
     * @var string|null
     */
    private ?string $documentationDetailText = null;

    /**
     * @var string|null
     */
    private ?string $documentationDetailContent = null;
    /**
     * @var string|null
     */
    private ?string $documentationDetailFilename = null;
    /**
     * @var string|null
     */
    private ?string $documentationDetailFileLocation= null;
    /**
     * @var int|null
     */
    private ?int $documentationDetailIndex = null;
    /**
     * @var int|null
     */
    private ?int $documentationTableColumn = null;
    /**
     * @var string|null
     */
    private ?string $documentationDetailTextSecond = null;
    /**
     * @var string|null
     */
    private ?string $documentationDetailTextThird = null;


    /**
     * @return string|null
     */
    public function getDocumentationDetailUuid(): ?string
    {
        return $this->documentationDetailUuid;
    }

    /**
     * @param string|null $documentationDetailUuid
     * @return void
     */
    public function setDocumentationDetailUuid(?string $documentationDetailUuid): void
    {
        $this->documentationDetailUuid = $documentationDetailUuid;
    }

    /**
     * @return string|null
     */
    public function getDocumentationDetailType(): ?string
    {
        return $this->documentationDetailType;
    }

    /**
     * @param string|null $documentationDetailType
     * @return void
     */
    public function setDocumentationDetailType(?string $documentationDetailType): void
    {
        $this->documentationDetailType = $documentationDetailType;
    }

    /**
     * @return string|null
     */
    public function getDocumentationDetailText(): ?string
    {
        return $this->documentationDetailText;
    }

    /**
     * @param string|null $documentationDetailText
     * @return void
     */
    public function setDocumentationDetailText(?string $documentationDetailText): void
    {
        $this->documentationDetailText = $documentationDetailText;
    }

    /**
     * @return string|null
     */
    public function getDocumentationDetailContent(): ?string
    {
        return $this->documentationDetailContent;
    }

    /**
     * @param string|null $documentationDetailContent
     * @return void
     */
    public function setDocumentationDetailContent(?string $documentationDetailContent): void
    {
        $this->documentationDetailContent = $documentationDetailContent;
    }

    /**
     * @return string|null
     */
    public function getDocumentationDetailFilename(): ?string
    {
        return $this->documentationDetailFilename;
    }

    /**
     * @param string|null $documentationDetailFilename
     * @return void
     */
    public function setDocumentationDetailFilename(?string $documentationDetailFilename): void
    {
        $this->documentationDetailFilename = $documentationDetailFilename;
    }

    /**
     * @return string|null
     */
    public function getDocumentationDetailFileLocation(): ?string
    {
        return $this->documentationDetailFileLocation;
    }

    /**
     * @param string|null $documentationDetailFileLocation
     * @return void
     */
    public function setDocumentationDetailFileLocation(?string $documentationDetailFileLocation): void
    {
        $this->documentationDetailFileLocation = $documentationDetailFileLocation;
    }

    /**
     * @return int|null
     */
    public function getDocumentationDetailIndex(): ?int
    {
        return $this->documentationDetailIndex;
    }

    /**
     * @param int|null $documentationDetailIndex
     * @return void
     */
    public function setDocumentationDetailIndex(?int $documentationDetailIndex): void
    {
        $this->documentationDetailIndex = $documentationDetailIndex;
    }

    /**
     * @return int|null
     */
    public function getDocumentationTableColumn(): ?int
    {
        return $this->documentationTableColumn;
    }

    /**
     * @param int|null $documentationTableColumn
     * @return void
     */
    public function setDocumentationTableColumn(?int $documentationTableColumn): void
    {
        $this->documentationTableColumn = $documentationTableColumn;
    }

    /**
     * @return string|null
     */
    public function getDocumentationDetailTextSecond(): ?string
    {
        return $this->documentationDetailTextSecond;
    }

    /**
     * @param string|null $documentationDetailTextSecond
     * @return void
     */
    public function setDocumentationDetailTextSecond(?string $documentationDetailTextSecond): void
    {
        $this->documentationDetailTextSecond = $documentationDetailTextSecond;
    }

    /**
     * @return string|null
     */
    public function getDocumentationDetailTextThird(): ?string
    {
        return $this->documentationDetailTextThird;
    }

    /**
     * @param string|null $documentationDetailTextThird
     * @return void
     */
    public function setDocumentationDetailTextThird(?string $documentationDetailTextThird): void
    {
        $this->documentationDetailTextThird = $documentationDetailTextThird;
    }

}
