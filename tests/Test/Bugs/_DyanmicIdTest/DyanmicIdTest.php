<?php

namespace tests\RavenDB\Test\Bugs\_DyanmicIdTest;

use DateInterval;
use DateTime;
use RavenDB\Documents\DocumentStore;
use ReflectionProperty;
use tests\RavenDB\RemoteTestBase;

class DyanmicIdTest extends RemoteTestBase
{
    protected function customizeStore(DocumentStore &$store): void
    {
        $store->getConventions()->setFindIdentityPropertyNameFromCollectionName(fn($typeName) => "ID");
        $store->getConventions()->setFindIdentityProperty(fn(ReflectionProperty $property) => $property->getName() == "ID");
    }

    public function testAddEntity(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $article = new Article();
                $article->setTitle("Article 1");
                $article->setPublishDate((new DateTime())->add(new DateInterval("P1D")));

                $session->store($article);
                $session->saveChanges();

                $this->assertNotNull($article->getID());

                $insertedArticle = $session->query(Article::class)
                    ->whereIn("ID", [$article->getID()])
                    ->andAlso()
                    ->whereGreaterThan("publishDate", new DateTime())
                    ->firstOrDefault();

                $this->assertNotNull($insertedArticle);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
