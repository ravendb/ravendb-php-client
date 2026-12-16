<?php

namespace tests\RavenDB\Test\Issues\RavenDB_21589Test;

use RavenDB\Documents\Session\DocumentQueryInterface;
use tests\RavenDB\RemoteTestBase;

class RavenDB_21589Test extends RemoteTestBase
{
    public function testAnyWithPredicateParameterCombinedWithWhere(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                for ($i = 0; $i < 10; $i++) {
                    $number = new Number();
                    $number->setValue($i + 1);
                    $session->store($number);
                }
                $session->saveChanges();

                $lessThan3OrGreaterThan7 = fn() => $session->query(Number::class)
                    ->waitForNonStaleResults()
                    ->openSubclause()
                    ->whereLessThan("value", 3)
                    ->orElse()
                    ->whereGreaterThan("value", 7)
                    ->closeSubclause();

                $equals4Or6 = fn(DocumentQueryInterface $q) => $q
                    ->openSubclause()
                    ->whereEquals("value", 4)
                    ->orElse()
                    ->whereEquals("value", 6)
                    ->closeSubclause();

                $r1 = $equals4Or6($lessThan3OrGreaterThan7()->andAlso())->count() > 0;
                $r3 = $equals4Or6($session->query(Number::class)->waitForNonStaleResults())->count() > 0;

                $this->assertFalse($r1);
                $this->assertTrue($r3);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
