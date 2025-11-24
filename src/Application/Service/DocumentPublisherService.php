<?php

namespace App\Application\Service;

use App\Domain\Entity\Document;
use App\Domain\Event\DocumentPublishedEvent;
use Symfony\Contracts\EventDispatcher\EventDispatcherInterface;

class DocumentPublisherService
{
    public function __construct(
        private readonly EventDispatcherInterface $dispatcher
    ) {}

    public function publish(Document $document): void
    {
        $document->publish();
        $event = new DocumentPublishedEvent($document);
        $this->dispatcher->dispatch($event, DocumentPublishedEvent::NAME);
    }
}