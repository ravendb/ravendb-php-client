<?php

namespace tests\RavenDB\Test\MailingList\_RavenCannotQueryAgainstFloatPropertyTest;

use DateTime;
use RavenDB\Documents\DocumentStoreInterface;
use tests\RavenDB\RemoteTestBase;

class RavenCannotQueryAgainstFloatPropertyTest extends RemoteTestBase
{
    public function testCanQueryAgainstFloatProperties(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->createData($store);

            $session = $store->openSession();
            try {
                $result = $session->query(OperationDoc::class, OperationDoc_Index::class)
                    ->waitForNonStaleResults()
                    ->whereLessThan("quantity", 0)
                    ->toList();

                $this->assertCount(3, $result);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanQueryAgainstFloatProperties2(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->createData($store);

            $session = $store->openSession();
            try {
                $result = $session->query(OperationDoc::class, OperationDoc_Index::class)
                    ->waitForNonStaleResults()
                    ->whereGreaterThanOrEqual("quantity", 0)
                    ->toList();

                $this->assertCount(6, $result);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private function createData(DocumentStoreInterface $store): void
    {
        (new OperationDoc_Index())->execute($store);

        $session = $store->openSession();
        try {
            $quantities = [
                "Pippo" => 100.0, "Pluto" => 90.0, "Paperino" => 80.0, "Minni" => 70.0, "Paperoga" => 200.0,
                "Gastone" => 220.0, "Qui" => -10.0, "Quo" => -3.0, "Qua" => -5.0,
            ];
            foreach ($quantities as $name => $quantity) {
                $doc = new OperationDoc();
                $doc->setName($name);
                $doc->setQuantity($quantity);
                $doc->setTimestamp(new DateTime());
                $session->store($doc);
            }
            $session->saveChanges();
        } finally {
            $session->close();
        }
    }
}
