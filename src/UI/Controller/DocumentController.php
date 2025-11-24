<?php

namespace App\UI\Controller;

use App\Application\DTO\PublishDocumentInputDto;
use App\Application\UseCase\PublishDocumentHandler;
use App\Domain\Entity\Document;
use App\Infrastructure\Security\Voter\DocumentVoter;
use App\UI\Validator\checkValidation;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;

#[Route('api/documents', name: 'api_document')]
class DocumentController extends AbstractController
{
    #[Route('/{id}/publish', name: '_publish', methods: ['POST'])]
    public function publish(?Document $document, PublishDocumentHandler $handler, checkValidation $validator): JsonResponse
    {
        if (!$document) {
            return new JsonResponse(['status' => 'error', 'message' => "Document non trouvé."], Response::HTTP_NOT_FOUND);
        }

        try {
            $this->denyAccessUnlessGranted(DocumentVoter::PUBLISH, $document);

            $dto = new PublishDocumentInputDto($document->getId());
            $errors = $validator->checkValidation($dto);
            if ($errors) {
                return $errors;
            }

            $publishedDocument = $handler->handle($dto);

            return new JsonResponse([
                "status"     => "success",
                "documentId" => $publishedDocument->getId()
            ], Response::HTTP_OK);

        } catch (AccessDeniedException $e) {
            return new JsonResponse(['status' => 'error', 'message' => $e->getMessage()], Response::HTTP_FORBIDDEN);
        } catch (\Exception $e) {
            return new JsonResponse(['status' => 'error', 'message' => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        }
    }
}