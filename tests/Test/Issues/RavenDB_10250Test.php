<?php

namespace tests\RavenDB\Test\Issues;

use RavenDB\Documents\Commands\Batches\PutCommandDataWithJson;
use RavenDB\Documents\Session\BeforeStoreEventArgs;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class RavenDB_10250Test extends RemoteTestBase
{
    public function testCanUseBeforeStoreToAddNewDocsToSaveChanges(): void
    {
        $store = $this->getDocumentStore();
        try {
            $store->addBeforeStoreListener(function ($sender, BeforeStoreEventArgs $args) {
                $args->getSession()->defer(new PutCommandDataWithJson($args->getDocumentId() . "/companion", null, null, [
                    "@metadata" => ["@collection" => "Friends"],
                    "name" => get_class($args->getEntity()),
                ]));
            });

            $session = $store->openSession();
            try {
                $session->store(new User(), "users/fred");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $companion = $session->load(User::class, "users/fred/companion");
                $this->assertNotNull($companion->getName());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
