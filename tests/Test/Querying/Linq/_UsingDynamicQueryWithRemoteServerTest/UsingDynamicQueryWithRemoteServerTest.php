<?php

namespace tests\RavenDB\Test\Querying\Linq\_UsingDynamicQueryWithRemoteServerTest;

use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Session\OrderingType;
use tests\RavenDB\RemoteTestBase;

class UsingDynamicQueryWithRemoteServerTest extends RemoteTestBase
{
    public function testCanPerformProjectionUsingClientLinqQuery(): void
    {
        $store = $this->getDocumentStore();
        try {
            $blog = new Blog();
            $blog->setTitle('one');
            $blog->setCategory('Ravens');
            $tags = new TagList();
            foreach (['tagOne', 'tagTwo'] as $name) {
                $tag = new Tag();
                $tag->setName($name);
                $tags->append($tag);
            }
            $blog->setTags($tags);
            $this->storeBlogs($store, [$blog]);

            $session = $store->openSession();
            try {
                $result = $session->query(Blog::class)
                    ->waitForNonStaleResults()
                    ->whereEquals('title', 'one')
                    ->andAlso()
                    ->whereEquals('tags[].name', 'tagTwo')
                    ->selectFields(BlogProjection::class)
                    ->single();

                $this->assertEquals('one', $result->getTitle());
                $this->assertEquals('Ravens', $result->getCategory());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanPerformLinqOrderByOnNumericField(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeBlogs($store, array_map(function (int $sortWeight) {
                $blog = new Blog();
                $blog->setSortWeight($sortWeight);
                return $blog;
            }, [2, 4, 1]));

            $session = $store->openSession();
            try {
                $descending = $session->query(Blog::class)
                    ->waitForNonStaleResults()
                    ->orderByDescending('sortWeight', OrderingType::long())
                    ->toList();
                $ascending = $session->query(Blog::class)
                    ->orderBy('sortWeight', OrderingType::long())
                    ->toList();

                $this->assertEquals([4, 2, 1], array_map(fn(Blog $b) => $b->getSortWeight(), $descending));
                $this->assertEquals([1, 2, 4], array_map(fn(Blog $b) => $b->getSortWeight(), $ascending));
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanPerformLinqOrderByOnTextField(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeBlogs($store, array_map(function (string $title) {
                $blog = new Blog();
                $blog->setTitle($title);
                return $blog;
            }, ['aaaaa', 'ccccc', 'bbbbb']));

            $session = $store->openSession();
            try {
                $descending = $session->query(Blog::class)
                    ->waitForNonStaleResults()
                    ->orderByDescending('title')
                    ->toList();
                $ascending = $session->query(Blog::class)
                    ->orderBy('title')
                    ->toList();

                $this->assertEquals(['ccccc', 'bbbbb', 'aaaaa'], array_map(fn(Blog $b) => $b->getTitle(), $descending));
                $this->assertEquals(['aaaaa', 'bbbbb', 'ccccc'], array_map(fn(Blog $b) => $b->getTitle(), $ascending));
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private function storeBlogs(DocumentStoreInterface $store, array $blogs): void
    {
        $session = $store->openSession();
        try {
            foreach ($blogs as $blog) {
                $session->store($blog);
            }
            $session->saveChanges();
        } finally {
            $session->close();
        }
    }
}
