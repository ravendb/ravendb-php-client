<?php

namespace tests\RavenDB\Test\Client;

use RavenDB\Constants\Headers;
use RavenDB\Constants\HttpStatusCode;
use RavenDB\Documents\Commands\MultiGet\GetRequest;
use RavenDB\Documents\Commands\MultiGet\GetRequestList;
use RavenDB\Documents\Commands\MultiGet\MultiGetCommand;
use RavenDB\Documents\DocumentStoreInterface;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class MultiGetTest extends RemoteTestBase
{
    public function testCanHandleCaching(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeUsers($store);

            $firstCommand = new MultiGetCommand($store->getRequestExecutor(), $this->docsRequests());
            $store->getRequestExecutor()->execute($firstCommand);

            $this->assertTrue($firstCommand->getResult()[0]->getHeaders()->offsetExists(Headers::ETAG));
            $this->assertTrue($firstCommand->getResult()[1]->getHeaders()->offsetExists(Headers::ETAG));

            $requests = $this->docsRequests();
            $requests[0]->getHeaders()->offsetSet(Headers::IF_NONE_MATCH, $firstCommand->getResult()[0]->getHeaders()[Headers::ETAG]);
            $requests[1]->getHeaders()->offsetSet(Headers::IF_NONE_MATCH, $firstCommand->getResult()[1]->getHeaders()[Headers::ETAG]);

            $secondCommand = new MultiGetCommand($store->getRequestExecutor(), $requests);
            $store->getRequestExecutor()->execute($secondCommand);

            $this->assertEquals(HttpStatusCode::NOT_MODIFIED, $secondCommand->getResult()[0]->getStatusCode());
            $this->assertEquals(HttpStatusCode::NOT_MODIFIED, $secondCommand->getResult()[1]->getStatusCode());
        } finally {
            $store->close();
        }
    }

    public function testRepeatedMultiGetIsServedFromHttpCache(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeUsers($store);

            $store->getRequestExecutor()->execute(new MultiGetCommand($store->getRequestExecutor(), $this->docsRequests()));

            $command = new MultiGetCommand($store->getRequestExecutor(), $this->docsRequests());
            $store->getRequestExecutor()->execute($command);

            $this->assertEquals(HttpStatusCode::NOT_MODIFIED, $command->getResult()[0]->getStatusCode());
            $this->assertEquals("Ayende", $command->getResult()[0]->getResult()["Results"][0]["name"]);
            $this->assertEquals(HttpStatusCode::NOT_MODIFIED, $command->getResult()[1]->getStatusCode());
            $this->assertEquals("Oren", $command->getResult()[1]->getResult()["Results"][0]["name"]);
        } finally {
            $store->close();
        }
    }

    private function storeUsers(DocumentStoreInterface $store): void
    {
        $session = $store->openSession();
        try {
            $user1 = new User();
            $user1->setName("Ayende");
            $session->store($user1, "users/1-A");
            $user2 = new User();
            $user2->setName("Oren");
            $session->store($user2, "users/2-A");
            $session->saveChanges();
        } finally {
            $session->close();
        }
    }

    private function docsRequests(): GetRequestList
    {
        $requests = new GetRequestList();
        foreach (["users/1-A", "users/2-A"] as $id) {
            $request = new GetRequest();
            $request->setUrl("/docs");
            $request->setQuery("?id=" . $id);
            $requests->append($request);
        }
        return $requests;
    }
}
