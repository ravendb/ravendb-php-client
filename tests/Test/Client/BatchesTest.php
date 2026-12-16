<?php

namespace tests\RavenDB\Test\Client;

use RavenDB\Documents\Commands\Batches\BatchOptions;
use RavenDB\Documents\Commands\Batches\DeleteCommandData;
use RavenDB\Documents\Commands\Batches\DeletePrefixedCommandData;
use RavenDB\Documents\Commands\Batches\PatchCommandData;
use RavenDB\Documents\Commands\Batches\PutCommandDataWithJson;
use RavenDB\Documents\Commands\Batches\SingleNodeBatchCommand;
use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Operations\GetStatisticsOperation;
use RavenDB\Documents\Operations\PatchRequest;
use RavenDB\Type\Duration;
use tests\RavenDB\Infrastructure\Entity\Company;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class BatchesTest extends RemoteTestBase
{
    public function testCanDoBatchOperations(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $user1 = new User();
                $user1->setName("John");
                $session->store($user1, "users/1-A");
                $user2 = new User();
                $user2->setName("Dave");
                $session->store($user2, "users/2-A");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $patchRequest = new PatchRequest();
            $patchRequest->setScript("this.name = 'Nhoj';");

            $options = new BatchOptions();
            $options->setRequestTimeout(Duration::ofSeconds(30));

            $command = new SingleNodeBatchCommand($store->getConventions(), [
                new PutCommandDataWithJson("users/3", null, null, ["name" => "James"]),
                new PatchCommandData("users/1-A", null, $patchRequest, null),
                new DeleteCommandData("users/2-A", null),
            ], $options);
            $this->assertEquals(30, $command->getTimeout()->getSeconds());

            $store->getRequestExecutor()->execute($command);

            $session = $store->openSession();
            try {
                $this->assertEquals("Nhoj", $session->load(User::class, "users/1-A")->getName());
                $this->assertNull($session->load(User::class, "users/2-A"));
                $this->assertEquals("James", $session->load(User::class, "users/3")->getName());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanDoBatchOperationsWithBatchIdentityRequest(): void
    {
        $store = $this->getDocumentStore();
        try {
            $patchRequest = new PatchRequest();
            $patchRequest->setScript("this.name = 'Nhoj';");

            $store->getRequestExecutor()->execute(new SingleNodeBatchCommand($store->getConventions(), [
                new PutCommandDataWithJson("users|", null, null, ["name" => "James1"]),
                new PutCommandDataWithJson("users|", null, null, ["name" => "James2"]),
                new PutCommandDataWithJson("users/123", null, null, ["name" => "James123"]),
                new PatchCommandData("users/1-A", null, $patchRequest, null),
                new DeleteCommandData("users/2-A", null),
                new PutCommandDataWithJson("users|", null, null, ["name" => "James3"]),
                new PutCommandDataWithJson("users|", null, null, ["name" => "James4"]),
            ]));

            $this->assertEquals(5, $this->countOfDocuments($store));

            $session = $store->openSession();
            try {
                $this->assertEquals("James1", $session->load(User::class, "users/1")->getName());
                $this->assertEquals("James2", $session->load(User::class, "users/2")->getName());
                $this->assertEquals("James3", $session->load(User::class, "users/3")->getName());
                $this->assertEquals("James4", $session->load(User::class, "users/4")->getName());
                $this->assertEquals("James123", $session->load(User::class, "users/123")->getName());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanDeleteDocumentsByPrefix(): void
    {
        $store = $this->getDocumentStore();
        try {
            $store->getRequestExecutor()->execute(new SingleNodeBatchCommand($store->getConventions(), [
                new PutCommandDataWithJson("users/1", null, null, ["name" => "John"]),
                new PutCommandDataWithJson("users/2", null, null, ["name" => "Dave"]),
                new PutCommandDataWithJson("companies/1", null, null, ["name" => "HR"]),
            ]));

            $store->getRequestExecutor()->execute(new SingleNodeBatchCommand($store->getConventions(), [
                new DeletePrefixedCommandData("users/"),
            ]));

            $this->assertEquals(1, $this->countOfDocuments($store));

            $session = $store->openSession();
            try {
                $this->assertNotNull($session->load(Company::class, "companies/1"));
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanUseDefer(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $session->advanced()->defer([
                    new PutCommandDataWithJson("company1", null, null, ["name" => "company 1"]),
                    new PutCommandDataWithJson("company2", null, null, ["name" => "company 2"]),
                ]);
                $session->advanced()->defer(new DeleteCommandData("company1", null));

                $session->saveChanges();

                $this->assertNull($session->load(Company::class, "company1"));
                $this->assertNotNull($session->load(Company::class, "company2"));
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private function countOfDocuments(DocumentStoreInterface $store): int
    {
        return $store->maintenance()->send(new GetStatisticsOperation())->getCountOfDocuments();
    }
}
