<?php

namespace App\Domain\Event;

use App\Domain\Entity\Document;
use Symfony\Contracts\EventDispatcher\Event;

class DocumentPublishedEvent extends Event
{
    public const NAME = 'document.published';

    public function __construct(private readonly Document $document)
    {
    }

    public function getDocument(): Document
    {
        return $this->document;
    }
}