<?php

namespace tests\RavenDB\Test\Issues\RavenDB_8728Test;

use DateTimeInterface;

class Post
{
    private ?DateTimeInterface $createdAt = null;
    private ?array $comments = null;

    public function __construct(?DateTimeInterface $createdAt = null, ?array $comments = null)
    {
        $this->createdAt = $createdAt;
        $this->comments = $comments;
    }

    public function getCreatedAt(): ?DateTimeInterface
    {
        return $this->createdAt;
    }

    public function setCreatedAt(?DateTimeInterface $createdAt): void
    {
        $this->createdAt = $createdAt;
    }

    public function getComments(): ?array
    {
        return $this->comments;
    }

    public function setComments(?array $comments): void
    {
        $this->comments = $comments;
    }
}
