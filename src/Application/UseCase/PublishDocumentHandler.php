<?php

namespace App\Application\UseCase;

use App\Application\DTO\PublishDocumentInputDto;
use App\Application\Service\DocumentPublisherService;
use App\Domain\Entity\Document;
use App\Infrastructure\Repository\DocumentRepository;
use App\Infrastructure\Security\Voter\DocumentVoter;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Security\Core\Authorization\AuthorizationCheckerInterface;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;

class PublishDocumentHandler
{
    public function __construct(
        private readonly DocumentRepository $repository,
        private readonly AuthorizationCheckerInterface $security,
        private readonly DocumentPublisherService $publisherService
    ) { }

    public function handle(PublishDocumentInputDto $dto): Document
    {
        $document = $this->repository->find($dto->getDocumentId());
        if (!$document) {
            throw new NotFoundHttpException(sprintf("Document avec l'ID %d non trouvé.", $dto->getDocumentId()));
        }

        if (!$this->security->isGranted(DocumentVoter::PUBLISH, $document)) {
            throw new AccessDeniedException("Vous n'avez pas la permission de publier ce document.");
        }

        $this->publisherService->publish($document);
        $this->repository->save($document);

        return $document;
    }
}