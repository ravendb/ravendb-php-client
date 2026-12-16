<?php

namespace tests\RavenDB\Test\MailingList\_AutoGenIndexLinqQueryTest;

class BookPost
{
    private ?string $title = null;
    private ?string $type = null;

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(?string $title): void
    {
        $this->title = $title;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(?string $type): void
    {
        $this->type = $type;
    }
}
