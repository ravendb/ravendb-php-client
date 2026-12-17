<?php

namespace tests\RavenDB\Test\Issues\RavenDB_11604Test;

use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Queries\QueryData;
use tests\RavenDB\RemoteTestBase;

class RavenDB_11604Test extends RemoteTestBase
{
    public function testCan_Use_RQL_Reserved_Words_As_Field_To_Fetch(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeUsers($store);

            $session = $store->openSession();
            try {
                $query = $session->query(User::class)
                    ->selectFields(UserGroup::class);

                $this->assertEquals("from 'Users' as __alias0 select __alias0.'group'", $query->toString());

                $results = $query->toList();
                $this->assertCount(10, $results);
                foreach ($results as $result) {
                    $this->assertGreaterThanOrEqual(0, $result->getGroup());
                    $this->assertLessThanOrEqual(3, $result->getGroup());
                }
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCan_Use_RQL_Reserved_Words_As_Field_To_Fetch_With_Other_Fields(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeUsers($store);

            $session = $store->openSession();
            try {
                $query = $session->query(User::class)
                    ->selectFields(UserWithGroup::class);

                $this->assertEquals("from 'Users' as __alias0 select __alias0.firstName, __alias0.'group', __alias0.lastName", $query->toString());

                $results = $query->toList();
                $this->assertCount(10, $results);
                foreach ($results as $result) {
                    $this->assertEquals("Test", $result->getFirstName());
                    $this->assertEquals("User", $result->getLastName());
                    $this->assertGreaterThanOrEqual(0, $result->getGroup());
                    $this->assertLessThanOrEqual(3, $result->getGroup());
                }
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCan_Use_RQL_Reserved_Words_As_Field_To_Fetch_With_Nested_Path(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                for ($i = 0; $i < 10; $i++) {
                    $group = new Group();
                    $group->setOrder("orders/" . $i);

                    $user = new User2();
                    $user->setGroup($group);
                    $session->store($user);
                }

                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $query = $session->query(User2::class)
                    ->selectFields(GroupOrder::class, new QueryData(["u.'group'.order"], ["'order'"], "u"));

                $this->assertEquals("from 'User2s' as u select u.'group'.order as 'order'", $query->toString());

                $results = $query->toList();
                $this->assertCount(10, $results);
                for ($i = 0; $i < count($results); $i++) {
                    $this->assertEquals("orders/" . $i, $results[$i]->getOrder());
                }
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private function storeUsers(DocumentStoreInterface $store): void
    {
        $session = $store->openSession();
        try {
            for ($i = 0; $i < 10; $i++) {
                $user = new User();
                $user->setFirstName("Test");
                $user->setLastName("User");
                $user->setGroup($i % 4);
                $session->store($user);
            }

            $session->saveChanges();
        } finally {
            $session->close();
        }
    }
}
