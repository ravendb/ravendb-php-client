<?php

namespace tests\RavenDB\Test\Issues\RavenDB_1443Test;

class Article
{
    private ?string $id = null;
    private ?string $name = null;
    private ?string $articleBody = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getArticleBody(): ?string
    {
        return $this->articleBody;
    }

    public function setArticleBody(?string $articleBody): void
    {
        $this->articleBody = $articleBody;
    }
}
