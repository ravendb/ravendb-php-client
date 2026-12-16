<?php

namespace tests\RavenDB\Test\Issues\RavenDB_955Test;

use tests\RavenDB\RemoteTestBase;

class RavenDB_955Test extends RemoteTestBase
{
    public function testCanQueryWithNullComparison(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                foreach ([1, null] as $value) {
                    $entity = new WithNullableField();
                    $entity->setTheNullableField($value);
                    $session->store($entity);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $this->assertEquals(1, $session->query(WithNullableField::class)
                    ->waitForNonStaleResults()
                    ->whereEquals("theNullableField", null)
                    ->count());

                $this->assertEquals(1, $session->query(WithNullableField::class)
                    ->waitForNonStaleResults()
                    ->whereNotEquals("theNullableField", null)
                    ->count());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
