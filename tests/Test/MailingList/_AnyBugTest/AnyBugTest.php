<?php

namespace tests\RavenDB\Test\MailingList\_AnyBugTest;

use RavenDB\Documents\DocumentStoreInterface;
use tests\RavenDB\RemoteTestBase;

class AnyBugTest extends RemoteTestBase
{
    public function testPassTest(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->createAnyOperatorBug($store);

            $session = $store->openSession();
            try {
                $matching = array_filter(
                    $session->query(AnyBug::class)->toList(),
                    fn(AnyBug $x) => !empty(array_filter(
                        $x->getBugs(),
                        fn(string $y) => str_starts_with($y, "roles/1") && str_ends_with($y, "staffs/2")
                    ))
                );

                $this->assertCount(1, $matching);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private function createAnyOperatorBug(DocumentStoreInterface $store): void
    {
        $session = $store->openSession();
        try {
            $bug1 = new AnyBug();
            $bug1->setId("anybugs/1");
            $bug1->setBugs(["roles/1,staffs/2", "roles/2,staffs/1"]);

            $bug2 = new AnyBug();
            $bug2->setId("anybugs/2");
            $bug2->setBugs(["roles/1,staffs/1", "roles/2,staffs/2"]);

            $session->store($bug1);
            $session->store($bug2);
            $session->saveChanges();
        } finally {
            $session->close();
        }
    }
}
