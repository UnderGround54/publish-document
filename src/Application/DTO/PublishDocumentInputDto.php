<?php

namespace App\Application\DTO;
use Symfony\Component\Validator\Constraints as Assert;

class PublishDocumentInputDto
{
    #[Assert\NotNull]
    #[Assert\Positive]
    public ?int $documentId = null;

    public function __construct(?int $documentId)
    {
        $this->documentId = $documentId;
    }

    public function getDocumentId(): ?int
    {
        return $this->documentId;
    }
}