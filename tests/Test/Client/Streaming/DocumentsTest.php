<?php

namespace tests\RavenDB\Test\Client\Streaming;

use stdClass;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class DocumentsTest extends RemoteTestBase
{
    public function testCanStreamDocs(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                for ($i = 0; $i < 200; $i++) {
                    $session->store(new User());
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $count = iterator_count($session->advanced()->streamStartingWith(stdClass::class, 'users/'));
            } finally {
                $session->close();
            }
            $this->assertEquals(200, $count);
        } finally {
            $store->close();
        }
    }
}
