<?php

namespace tests\RavenDB\Test\Querying\Linq\_DynamicIndexesWithCollectionsTest;

use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Type\Duration;
use tests\RavenDB\RemoteTestBase;

class DynamicIndexesWithCollectionsTest extends RemoteTestBase
{
    public function testCanPerformDynamicQueryUsingClientLinqQueryWithNestedCollection(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeBlogs($store, [['one', 'Ravens', 'Birds'], ['two', 'Rhinos', 'Mammals'], ['three', 'Rhinos', 'Mammals']]);

            $session = $store->openSession();
            try {
                $results = $session->query(Blog::class)
                    ->waitForNonStaleResults(Duration::ofSeconds(5))
                    ->whereEquals('tags[].name', 'Birds')
                    ->toList();

                $this->assertCount(1, $results);
                $this->assertEquals('one', $results[0]->getTitle());
                $this->assertEquals('Ravens', $results[0]->getCategory());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanPerformDynamicQueryUsingClientLinqQuery(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeBlogs($store, [['one', 'Ravens', null], ['two', 'Rhinos', null], ['three', 'Rhinos', null]]);

            $session = $store->openSession();
            try {
                $results = $session->query(Blog::class)
                    ->waitForNonStaleResults()
                    ->whereEquals('category', 'Rhinos')
                    ->andAlso()
                    ->whereEquals('title.Length', 3)
                    ->toList();

                $this->assertCount(1, $results);
                $this->assertEquals('two', $results[0]->getTitle());
                $this->assertEquals('Rhinos', $results[0]->getCategory());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testQueryForASpecificTypeDoesNotBringBackOtherTypes(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $session->store(new BlogTag());
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $results = $session->query(Blog::class)
                    ->selectFields(null, 'category')
                    ->toList();

                $this->assertCount(0, $results);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private function storeBlogs(DocumentStoreInterface $store, array $rows): void
    {
        $session = $store->openSession();
        try {
            foreach ($rows as [$title, $category, $tagName]) {
                $blog = new Blog();
                $blog->setTitle($title);
                $blog->setCategory($category);
                if ($tagName !== null) {
                    $tag = new BlogTag();
                    $tag->setName($tagName);
                    $tags = new BlogTagList();
                    $tags->append($tag);
                    $blog->setTags($tags);
                }
                $session->store($blog);
            }
            $session->saveChanges();
        } finally {
            $session->close();
        }
    }
}
