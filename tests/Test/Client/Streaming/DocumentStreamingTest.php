<?php

namespace tests\RavenDB\Test\Client\Streaming;

use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class DocumentStreamingTest extends RemoteTestBase
{
    public function testCanStreamDocumentsStartingWith(): void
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

            $count = 0;
            $session = $store->openSession();
            try {
                foreach ($session->advanced()->streamStartingWith(User::class, 'users/') as $result) {
                    $count++;
                    $this->assertInstanceOf(User::class, $result->getDocument());
                }
            } finally {
                $session->close();
            }
            $this->assertEquals(200, $count);
        } finally {
            $store->close();
        }
    }
}
