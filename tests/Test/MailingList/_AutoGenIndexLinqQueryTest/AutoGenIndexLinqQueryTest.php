<?php

namespace tests\RavenDB\Test\MailingList\_AutoGenIndexLinqQueryTest;

use tests\RavenDB\RemoteTestBase;

class AutoGenIndexLinqQueryTest extends RemoteTestBase
{
    public function testShouldWork(): void
    {
        $store = $this->getDocumentStore();
        try {
            $bookName = "Book";

            $session = $store->openSession();
            try {
                foreach ([BookPostType::BooPost1, BookPostType::BooPost2] as $type) {
                    $post = new BookPost();
                    $post->setTitle("A post");
                    $post->setType($type->value);

                    $book = new Book();
                    $book->setName($bookName);
                    $book->setPosts([$post]);

                    $session->store($book);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $session->query(Book::class)->waitForNonStaleResults()->toList();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $bookPage = $session->query(Book::class)
                    ->whereIn("name", [$bookName])
                    ->andAlso()
                    ->whereIn("posts[].type", [BookPostType::BooPost1->value])
                    ->toList();

                $this->assertCount(1, $bookPage);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
