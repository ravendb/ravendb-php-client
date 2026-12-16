<?php

namespace tests\RavenDB\Test\Bugs\_MultiMapWithoutReduceTest;

use tests\RavenDB\RemoteTestBase;

class MultiMapWithoutReduceTest extends RemoteTestBase
{
    public function testCanQueryFromMultipleSources(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $user = new User();
                $user->setName("Ayende Rahien");
                $session->store($user);

                for ($i = 0; $i < 5; $i++) {
                    $post = new Post();
                    $post->setAuthorId($user->getId());
                    $post->setTitle("blah");
                    $session->store($post);
                }

                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $users = $session->query(User::class)->waitForNonStaleResults()->count();
                $posts = $session->query(Post::class)->waitForNonStaleResults()->count();

                $this->assertEquals(1, $users);
                $this->assertEquals(5, $posts);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
