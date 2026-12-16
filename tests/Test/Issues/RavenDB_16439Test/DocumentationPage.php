<?php

namespace tests\RavenDB\Test\Issues\RavenDB_16439Test;

class DocumentationPage
{
    private ?string $id = null;
    private ?string $title = null;
    private ?string $textContent = null;

    public static function create(string $title, string $textContent): DocumentationPage
    {
        $page = new DocumentationPage();
        $page->title = $title;
        $page->textContent = $textContent;
        return $page;
    }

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

    public function getTextContent(): ?string
    {
        return $this->textContent;
    }

    public function setTextContent(?string $textContent): void
    {
        $this->textContent = $textContent;
    }
}
