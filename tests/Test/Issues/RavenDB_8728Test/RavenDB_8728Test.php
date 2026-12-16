<?php

namespace tests\RavenDB\Test\Issues\RavenDB_8728Test;

use DateTime;
use RavenDB\Documents\Session\GroupByField;
use tests\RavenDB\RemoteTestBase;

class RavenDB_8728Test extends RemoteTestBase
{
    public function testCan_sum_or_group_by_list_count(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $session->store(new Order("companies/1", [new OrderLine(), new OrderLine()]));
                $session->store(new Order("companies/1", [new OrderLine(), new OrderLine()]));
                $session->saveChanges();

                $results = $session->advanced()
                    ->rawQuery(GroupResult::class, "from Orders group by company select sum(lines.Length) as linesLength")
                    ->toList();

                $this->assertCount(1, $results);
                $this->assertEquals(4, $results[0]->getLinesLength());

                $results2 = $session->advanced()
                    ->rawQuery(GroupResult::class, "from Orders group by lines.Length select count(lines.Length), key() as linesLength")
                    ->toList();

                $this->assertCount(1, $results2);
                $this->assertEquals(2, $results2[0]->getCount());
                $this->assertEquals(2, $results2[0]->getLinesLength());

                $results3 = $session->query(Order::class)
                    ->groupBy("company")
                    ->selectSum(new GroupByField("lines.Length", "linesLength"))
                    ->ofType(GroupResult::class)
                    ->toList();

                $this->assertCount(1, $results3);
                $this->assertEquals(4, $results3[0]->getLinesLength());

                $results4 = $session->query(Order::class)
                    ->groupBy("lines.Length")
                    ->selectKey("lines.Length", "linesLength")
                    ->selectCount()
                    ->ofType(GroupResult::class)
                    ->toList();

                $this->assertCount(1, $results4);
                $this->assertEquals(2, $results4[0]->getCount());
                $this->assertEquals(2, $results4[0]->getLinesLength());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCan_sum_or_group_by_array_length(): void
    {
        $store = $this->getDocumentStore();
        try {
            $createdAt = new DateTime();

            $session = $store->openSession();
            try {
                for ($i = 0; $i < 3; $i++) {
                    $session->store(new Post($createdAt, array_fill(0, 4, null)));
                }
                $session->saveChanges();

                $results = $session->advanced()
                    ->rawQuery(GroupResult::class, "from Posts group by createdAt select sum(comments.Length) as commentsCount, count() as postsCount")
                    ->waitForNonStaleResults()
                    ->toList();

                $this->assertCount(1, $results);
                $this->assertEquals(3, $results[0]->getPostsCount());
                $this->assertEquals(12, $results[0]->getCommentsCount());

                $results4 = $session->query(Post::class)
                    ->waitForNonStaleResults()
                    ->groupBy("comments.Length")
                    ->selectKey("comments.Length", "commentsLength")
                    ->selectCount()
                    ->ofType(GroupResult::class)
                    ->toList();

                $this->assertCount(1, $results4);
                $this->assertEquals(3, $results4[0]->getCount());
                $this->assertEquals(4, $results4[0]->getCommentsLength());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
