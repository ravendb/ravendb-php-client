<?php

namespace tests\RavenDB\Test\MailingList\_AutoGenIndexLinqQueryTest;

class Book
{
    private ?string $name = null;
    private ?array $posts = null;

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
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
