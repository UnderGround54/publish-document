<?php

namespace App\Infrastructure\Security\Voter;

use App\Domain\Entity\Document;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

class DocumentVoter extends Voter
{
    public const PUBLISH = 'DOCUMENT_PUBLISH';

    protected function supports(string $attribute, mixed $subject): bool
    {
        return $attribute === self::PUBLISH && $subject instanceof Document;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token): bool
    {
        /** @var Document $document */
        $document = $subject;
        $userEmail = 'unclebob@clean.com';

        return match ($attribute) {
            self::PUBLISH => $document->getAuthorEmail() === $userEmail,
            default => false,
        };

    }
}