<?php

namespace tests\RavenDB\Test\Client\Queries\_QueryValueConverterTest;

use RavenDB\Documents\DocumentStore;
use RavenDB\Documents\Indexes\RangeType;
use tests\RavenDB\RemoteTestBase;

class QueryValueConverterTest extends RemoteTestBase
{
    protected function customizeStore(DocumentStore &$store): void
    {
        $store->getConventions()->registerQueryValueConverter(
            Hours::class,
            function (string $fieldName, Hours $value, bool $forRange, mixed &$objValue): bool {
                $objValue = $value->getHours() * 3600;
                return true;
            },
            RangeType::Long
        );
    }

    public function testCanFilterByConvertedValue(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->assertEquals(RangeType::Long, $store->getConventions()->getRangeType(Hours::class));
            $this->assertEquals(RangeType::Double, $store->getConventions()->getRangeType('?float'));

            $session = $store->openSession();
            try {
                foreach ([1, 2, 3] as $hours) {
                    $task = new Task();
                    $task->setSeconds($hours * 3600);
                    $session->store($task);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $this->assertCount(2, $session->query(Task::class)
                    ->waitForNonStaleResults()
                    ->whereGreaterThan('seconds', new Hours(1))
                    ->toList());

                $this->assertCount(1, $session->query(Task::class)
                    ->whereEquals('seconds', new Hours(3))
                    ->toList());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
