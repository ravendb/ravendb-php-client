<?php

namespace tests\RavenDB\Test\MailingList\_TonyTest;

class TestBlog
{
    private ?string $id = null;
    private ?string $title = null;
    private ?int $weighting = null;
    private ?array $posts = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(?string $title): void
    {
        $this->title = $title;
    }

    public function getWeighting(): ?int
    {
        return $this->weighting;
    }

    public function setWeighting(?int $weighting): void
    {
        $this->weighting = $weighting;
    }

    public function getPosts(): ?array
    {
        return $this->posts;
    }

    public function setPosts(?array $posts): void
    {
        $this->posts = $posts;
    }
}
