<?php

namespace tests\RavenDB\Test\MailingList\_TonyTest;

use RavenDB\Documents\Session\OrderingType;
use tests\RavenDB\RemoteTestBase;

class TonyTest extends RemoteTestBase
{
    public function testSortBys(): void
    {
        $values = [3, 20, 100];

        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                foreach ($values as $value) {
                    $blog = new TestBlog();
                    $blog->setTitle("Test" . $value);
                    $blog->setWeighting($value);
                    $blog->setPosts(array_fill(0, $value, null));
                    $session->store($blog);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                /** @var TestBlog[] $blogsInWeightingOrder */
                $blogsInWeightingOrder = $session->query(TestBlog::class)
                    ->waitForNonStaleResults()
                    ->orderBy("weighting", OrderingType::long())
                    ->toList();

                /** @var TestBlog[] $blogsInPostsCountOrder */
                $blogsInPostsCountOrder = $session->query(TestBlog::class)
                    ->waitForNonStaleResults()
                    ->orderBy("posts.Count", OrderingType::long())
                    ->toList();

                foreach ($values as $i => $value) {
                    $this->assertEquals($value, $blogsInWeightingOrder[$i]->getWeighting());
                    $this->assertCount($value, $blogsInPostsCountOrder[$i]->getPosts());
                }
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
