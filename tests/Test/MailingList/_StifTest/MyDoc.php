<?php

namespace tests\RavenDB\Test\MailingList\_StifTest;

class MyDoc
{
    private ?string $id = null;
    private ?string $message = null;
    private LogTypeEnum $type = LogTypeEnum::Usage;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getMessage(): ?string
    {
        return $this->message;
    }

    public function setMessage(?string $message): void
    {
        $this->message = $message;
    }

    public function getType(): LogTypeEnum
    {
        return $this->type;
    }

    public function setType(LogTypeEnum $type): void
    {
        $this->type = $type;
    }
}
