<?php

namespace App\Traits;

use DateTime;

trait HasTimestamp
{
    public readonly DateTime $createdAt;
    public DateTime $updatedAt;

    public function __construct()
    {
        $this->createdAt = new DateTime('now');
        $this->updatedAt = new DateTime('now');
    }

    public function updateTimestamp(): void
    {
        echo __METHOD__ . "\n";
        $this->updatedAt = new DateTime('now');
    }
}
