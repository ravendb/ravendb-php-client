<?php

namespace tests\RavenDB\Test\MailingList\_DistinctBugTest;

use tests\RavenDB\RemoteTestBase;

class DistinctBugTest extends RemoteTestBase
{
    public function testDistinctByValue(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $first = new TestClass();
                $first->setValue("test1");
                $first->setValue2("");
                $session->store($first);

                foreach (["test2", "test3"] as $value) {
                    $testClass = new TestClass();
                    $testClass->setValue($value);
                    $session->store($testClass);
                }

                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $values = $session->query(TestClass::class)
                    ->selectFields(null, "value")
                    ->distinct()
                    ->toList();

                $this->assertCount(3, $values);
                $this->assertContains("test2", $values);

                $values2 = $session->query(TestClass::class)
                    ->selectFields(null, "value2")
                    ->distinct()
                    ->toList();

                $this->assertNotContains("TestClasses-2", $values2);
                $this->assertCount(2, $values2);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
