<?php

namespace tests\RavenDB\Test\MailingList\_NullableEnumsTest;

class ModelWithEnum
{
    private ?string $category = "Normal";
    private ?string $nullableCategory = null;

    public function getCategory(): ?string
    {
        return $this->category;
    }

    public function setCategory(?string $category): void
    {
        $this->category = $category;
    }

    public function getNullableCategory(): ?string
    {
        return $this->nullableCategory;
    }

    public function setNullableCategory(?string $nullableCategory): void
    {
        $this->nullableCategory = $nullableCategory;
    }
}
