<?php

namespace tests\RavenDB\Test\MailingList\_LuceneSearchSampleTest;

class SampleModel2
{
    private ?string $id = null;
    private ?string $irrelevantData = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getIrrelevantData(): ?string
    {
        return $this->irrelevantData;
    }

    public function setIrrelevantData(?string $irrelevantData): void
    {
        $this->irrelevantData = $irrelevantData;
    }
}
