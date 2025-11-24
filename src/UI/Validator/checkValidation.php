<?php

namespace App\UI\Validator;

use App\Application\DTO\PublishDocumentInputDto;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class checkValidation
{
    public function __construct(
        private readonly ValidatorInterface $validator
    ){}

    public function checkValidation(PublishDocumentInputDto $dto): null|JsonResponse
    {
        $errors = $this->validator->validate($dto);
        if (count($errors) > 0) {
            $errorMessages = [];
            foreach ($errors as $error) {
                $errorMessages[] = $error->getMessage();
            }
            return new JsonResponse(['status' => 'error', 'message' => implode(', ', $errorMessages)], Response::HTTP_BAD_REQUEST);
        }

        return null;
    }
}