<?php

namespace App\EventSubscriber;

use App\Domain\Event\DocumentPublishedEvent;
use Psr\Log\LoggerInterface;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

class DocumentPublisherListener implements EventSubscriberInterface
{
    public function __construct(private readonly LoggerInterface $logger)
    {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            DocumentPublishedEvent::NAME => 'onDocumentPublished',
        ];
    }

    public function onDocumentPublished(DocumentPublishedEvent $event): void
    {
        $document = $event->getDocument();

        $this->logger->info(sprintf(
            "Document #%d (Titre: %s) a été publié. Date: %s. Notification envoyée.",
            $document->getId(),
            $document->getTitle(),
            $document->getPublishedAt()->format('Y-m-d H:i:s')
        ));
    }
}