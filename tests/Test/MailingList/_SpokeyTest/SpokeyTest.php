<?php

namespace tests\RavenDB\Test\MailingList\_SpokeyTest;

use tests\RavenDB\RavenTestHelper;
use tests\RavenDB\RemoteTestBase;

class SpokeyTest extends RemoteTestBase
{
    public function testCanQueryEmptyList(): void
    {
        $this->assertQueryOnEmptyCollection("zipCodes2", "zipCodes2.Count");
    }

    public function testCanQueryEmptyArray(): void
    {
        $this->assertQueryOnEmptyCollection("zipCodes", "zipCodes.Length");
    }

    private function assertQueryOnEmptyCollection(string $property, string $field): void
    {
        $user = new Employee();
        $user->setFirstName("Joe");
        $user->{"set" . ucfirst($property)}([]);

        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $session->store($user);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $result = $session->query(Employee::class)
                    ->waitForNonStaleResults()
                    ->whereEquals($field, 0)
                    ->toList();

                RavenTestHelper::assertNoIndexErrors($store);
                $this->assertCount(1, $result);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
