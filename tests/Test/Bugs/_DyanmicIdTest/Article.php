<?php

namespace tests\RavenDB\Test\Bugs\_DyanmicIdTest;

use DateTimeInterface;

class Article
{
    private ?string $ID = null;
    private ?string $title = null;
    private ?DateTimeInterface $publishDate = null;

    public function getID(): ?string
    {
        return $this->ID;
    }

    public function setID(?string $ID): void
    {
        $this->ID = $ID;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(?string $title): void
    {
        $this->title = $title;
    }

    public function getPublishDate(): ?DateTimeInterface
    {
        return $this->publishDate;
    }

    public function setPublishDate(?DateTimeInterface $publishDate): void
    {
        $this->publishDate = $publishDate;
    }
}
