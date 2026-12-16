<?php

namespace tests\RavenDB\Test\Bugs\_CanReadEntityWithUrlIdTest;

use tests\RavenDB\RemoteTestBase;

class CanReadEntityWithUrlIdTest extends RemoteTestBase
{
    public function testCanLoadEntitiesWithIdContainingUrl(): void
    {
        $id = "mssage@msmq://local/Sample.AppService";

        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $event = new Event();
                $event->setId($id);
                $event->setTag("tag");
                $session->store($event);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                /** @var Event $loaded */
                $loaded = $session->query(Event::class)
                    ->whereEquals("id", $id)
                    ->single();

                $this->assertNotNull($loaded);
                $this->assertEquals("tag", $loaded->getTag());
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $loaded = $session->load(Event::class, $id);

                $this->assertNotNull($loaded);
                $this->assertEquals("tag", $loaded->getTag());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
