<?php

namespace tests\RavenDB\Test\Issues\RavenDB_21777Test;

use RavenDB\Documents\Session\DocumentSessionInterface;
use tests\RavenDB\RemoteTestBase;

class RavenDB_21777Test extends RemoteTestBase
{
    public function testQueryWithAnyOnStaticIndex(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $m1 = Member::create("abc", "Contributor", 21);
                $m2 = Member::create("bcd", "Contributor", 37);

                $e1 = new Entity();
                $e1->setName("CoolName");
                $e1->setMembers([$m1, $m2]);

                $session->store($m1);
                $session->store($m2);
                $session->store($e1);
                $session->saveChanges();

                (new DummyIndex())->execute($store);
                $this->waitForIndexing($store);

                $this->assertCount(0, self::membersMatching($session, "abc", 37, "Contributor"));
                $this->assertCount(1, self::membersMatching($session, "abc", 21, "Contributor"));
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private static function membersMatching(DocumentSessionInterface $session, string $userId, int $value, string $role): array
    {
        return $session->query(Entity::class, DummyIndex::class)
            ->whereEquals("members_userId", $userId)
            ->andAlso()->whereEquals("members_value", $value)
            ->andAlso()->whereEquals("members_role", $role)
            ->toList();
    }
}
