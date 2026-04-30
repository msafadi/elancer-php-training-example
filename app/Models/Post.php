<?php

namespace App\Models;

use App\Enums\Status;
use App\Traits\HasTimestamp;
use App\Traits\CanUpdated;
use InvalidArgumentException;

class Post extends Model
{
    use HasTimestamp;
    use CanUpdated {
        HasTimestamp::updateTimestamp insteadof CanUpdated;
        CanUpdated::updateTimestamp as updateTime;
    }

    public array $tags = [];
    public User $user;

    protected Status $status = Status::Published;

    // Propery hooks PHP 8.4
    public $slug {
        get => strtolower(str_replace(' ', '-', $this->slug));
        set {
            $this->slug = $value;
        }
    }

    public $summary {
        get => substr($this->content, 0, 30) . '...';
    }

    public function __construct(public ?string $title = null, public ?string $content = null, array $tags = [])
    {
        $this->tags = $tags;
    }

    public function isPublished(): bool
    {
        return $this->status === 'published';
    }

    public function setStatus(Status $status): self
    {
        $this->status = $status;
        return $this;
    }

    public function getStatus(): Status
    {
        return $this->status;
    }

    public function getId()
    {
        return $this->id;
    }

    public function __toString(): string
    {
        return $this->title;
    }

    public function __invoke()
    {
        return $this->content;
    }

    public function __get($name)
    {
        if ($name === 'category') {
            return 'General';
        }
    }
}
