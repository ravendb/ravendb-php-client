<?php

namespace tests\RavenDB\Test\MailingList\_LuceneSortDoubleTest;

class ClassWithDouble
{
    private ?string $id = null;
    private ?float $rating = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getRating(): ?float
    {
        return $this->rating;
    }

    public function setRating(?float $rating): void
    {
        $this->rating = $rating;
    }
}
