<?php

namespace tests\RavenDB\Test\MailingList\_GalTest;

use RavenDB\Documents\Session\QueryStatistics;
use tests\RavenDB\RemoteTestBase;

class GalTest extends RemoteTestBase
{
    public function testUsingInQuery(): void
    {
        $id1 = "00000000-0000-0000-0000-000000000001";
        $id2 = "00000000-0000-0000-0000-000000000002";
        $id3 = "00000000-0000-0000-0000-000000000003";

        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                foreach ([$id1 => "one", $id2 => "two", $id3 => "three"] as $id => $name) {
                    $blogPost = new BlogPost();
                    $blogPost->setId($id);
                    $blogPost->setName($name);
                    $session->store($blogPost);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $this->waitForIndexing($store);

            $session = $store->openSession();
            try {
                $myGroupOfIds = [$id1, $id3];

                $goodResult = $session->query(BlogPost::class)
                    ->whereIn("id", $myGroupOfIds)
                    ->toList();

                $this->assertCount(2, $goodResult);

                $stats = new QueryStatistics();
                $badResult = $session->query(BlogPost::class)
                    ->statistics($stats)
                    ->whereIn("id", $myGroupOfIds)
                    ->selectFields(null, "name")
                    ->toList();

                $this->assertCount(2, $badResult);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
