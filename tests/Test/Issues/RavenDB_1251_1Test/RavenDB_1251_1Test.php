<?php

namespace tests\RavenDB\Test\Issues\RavenDB_1251_1Test;

use RavenDB\Documents\Session\OrderingType;
use RavenDB\Type\Duration;
use tests\RavenDB\RemoteTestBase;

class RavenDB_1251_1Test extends RemoteTestBase
{
    public function testTimeSpan_Can_Filter_By_Value(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                foreach ([-2, -1, 0, 1, 2] as $hours) {
                    $foo = new Foo();
                    $foo->setBar(Duration::ofHours($hours));
                    $session->store($foo);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $result = $session->query(Foo::class)
                    ->waitForNonStaleResults()
                    ->whereGreaterThan("bar", Duration::ofMinutes(-90))
                    ->orderByDescending("bar", OrderingType::long())
                    ->toList();

                $this->assertEquals(
                    [2, 1, 0, -1],
                    array_map(fn(Foo $foo) => intdiv($foo->getBar()->toMillis(), 3600000), $result)
                );
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
