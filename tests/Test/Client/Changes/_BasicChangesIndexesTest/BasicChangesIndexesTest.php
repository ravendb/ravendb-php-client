<?php

namespace tests\RavenDB\Test\Client\Changes\_BasicChangesIndexesTest;

use RavenDB\Documents\Changes\IndexChange;
use RavenDB\Type\Duration;
use tests\RavenDB\RemoteTestBase;

class BasicChangesIndexesTest extends RemoteTestBase
{
    public function testCanSubscribeToSingleIndexChanges(): void
    {
        $store = $this->getDocumentStore();
        try {
            $changes = $store->changes();
            $changes->ensureConnectedNow();

            $index1 = new Index1();
            $index2 = new Index2();

            $index1Changes = [];
            $index2Changes = [];

            $index1Observable = $changes->forIndex($index1->getIndexName());
            $index2Observable = $changes->forIndex($index2->getIndexName());

            $index1Observable->subscribe(function (IndexChange $change) use (&$index1Changes) {
                $index1Changes[] = $change;
            });
            $index2Observable->subscribe(function (IndexChange $change) use (&$index2Changes) {
                $index2Changes[] = $change;
            });

            $index1Observable->ensureSubscribedNow();
            $index2Observable->ensureSubscribedNow();

            $index1->execute($store);
            $index2->execute($store);

            $this->assertTrue($changes->processChanges(Duration::ofSeconds(30), function () use (&$index1Changes, &$index2Changes) {
                return count($index1Changes) > 0 && count($index2Changes) > 0;
            }));

            foreach ($index1Changes as $change) {
                $this->assertEquals($index1->getIndexName(), $change->getName());
            }
            foreach ($index2Changes as $change) {
                $this->assertEquals($index2->getIndexName(), $change->getName());
            }
        } finally {
            $store->close();
        }
    }

    public function testCanSubscribeToAllIndexChanges(): void
    {
        $store = $this->getDocumentStore();
        try {
            $changes = $store->changes();
            $changes->ensureConnectedNow();

            $index1 = new Index1();
            $index2 = new Index2();

            $names = [];
            $indexObservable = $changes->forAllIndexes();
            $indexObservable->subscribe(function (IndexChange $change) use (&$names) {
                $names[$change->getName()] = true;
            });
            $indexObservable->ensureSubscribedNow();

            $index1->execute($store);
            $index2->execute($store);

            $this->assertTrue($changes->processChanges(Duration::ofSeconds(30), function () use (&$names, $index1, $index2) {
                return isset($names[$index1->getIndexName()], $names[$index2->getIndexName()]);
            }));
        } finally {
            $store->close();
        }
    }
}
