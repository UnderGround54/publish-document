<?php

namespace App\Domain\Enum;

enum DocumentStatusEnum: string
{
    case DRAFT = 'draft';
    case REVIEW = 'review';
    case PUBLISHED = 'published';

    public function label(): string
    {
        return match ($this) {
            self::DRAFT  => "Draft",
            self::REVIEW   => 'Review',
            self::PUBLISHED => 'Published',
        };
    }
}