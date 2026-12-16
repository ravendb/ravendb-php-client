<?php

namespace tests\RavenDB\Test\Issues\RavenDB_3460Test;

use RavenDB\Documents\Commands\QueryCommand;
use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Queries\IndexQuery;
use RavenDB\Documents\Queries\QueryResult;
use tests\RavenDB\RemoteTestBase;

class RavenDB_3460Test extends RemoteTestBase
{
    public function testSingleEncodingInHttpQueryShouldWork(): void
    {
        $store = $this->getDocumentStore();
        try {
            $customers = $this->setupAndGetCustomers($store);
            $this->assertNotEmpty($customers);

            $result = $this->executeQuery($store, "FROM INDEX 'CustomersIndex' WHERE number=1");
            $this->assertNotEmpty($result->getResults());
        } finally {
            $store->close();
        }
    }

    public function testCan_query_for_special_percentage_character(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $user = new User();
                $user->setFirstName("%2F");
                $session->store($user);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $this->waitForIndexing($store);

            $session = $store->openSession();
            try {
                $queryResult = $session->query(User::class)
                    ->whereEquals("firstName", "%2F")
                    ->toList();
                $this->assertCount(1, $queryResult);
            } finally {
                $session->close();
            }

            $result = $this->executeQuery($store, "FROM Users WHERE firstName='%2F'");
            $this->assertNotEmpty($result->getResults());
            $this->assertEquals(1, $result->getTotalResults());
        } finally {
            $store->close();
        }
    }

    private function executeQuery(DocumentStoreInterface $store, string $query): QueryResult
    {
        $session = $store->openSession();
        try {
            $command = new QueryCommand($session, new IndexQuery($query), false, false);
            $store->getRequestExecutor()->execute($command);
            return $command->getResult();
        } finally {
            $session->close();
        }
    }

    private function setupAndGetCustomers(DocumentStoreInterface $store): array
    {
        (new CustomersIndex())->execute($store);

        $session = $store->openSession();
        try {
            $customer = new Customer();
            $customer->setNumber(1);
            $session->store($customer);
            $session->saveChanges();
        } finally {
            $session->close();
        }

        $session = $store->openSession();
        try {
            return $session->query(Customer::class, CustomersIndex::class)
                ->waitForNonStaleResults()
                ->whereEquals("number", 1)
                ->toList();
        } finally {
            $session->close();
        }
    }
}
