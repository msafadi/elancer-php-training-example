<?php

namespace App\Traits;

use DateTime;

trait CanUpdated
{
    public function updateTimestamp(): void
    {
        echo __METHOD__ . "\n";
        $this->updatedAt = new DateTime('now');
    }
}
