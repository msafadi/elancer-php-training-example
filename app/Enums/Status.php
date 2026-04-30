<?php

namespace App\Enums;

use App\Interfaces\HasColor;
use App\Traits\CanUpdated;
use App\Traits\HasTimestamp;

enum Status: string implements HasColor
{
    use CanUpdated;

    case Draft = 'draft';
    case Published = 'published';
    case Archived = 'archived';

    public function color(): string
    {
        return match ($this) {
            self::Draft => 'yellow',
            self::Published => 'green',
            self::Archived => 'red',
        };
    }
}
