<?php

namespace tests\RavenDB\Test\Client\Streaming\_OnBeforeQueryTest;

class Article
{
    public ?string $id = null;
    public ?string $tenantId = null;
    public ?string $title = null;
    public bool $deleted = false;

    public static function create(string $tenantId, string $title, bool $deleted): self
    {
        $article = new self();
        $article->tenantId = $tenantId;
        $article->title = $title;
        $article->deleted = $deleted;
        return $article;
    }
}
