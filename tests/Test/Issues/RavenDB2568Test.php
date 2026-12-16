<?php

namespace tests\RavenDB\Test\Issues;

use stdClass;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class RavenDB2568Test extends RemoteTestBase
{
    public function testStreamingSkipAfter(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                foreach (['users/01', 'users/02', 'users/03', 'users/10', 'users/12'] as $id) {
                    $session->store(new User(), $id);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $results = $session->advanced()->streamStartingWith(stdClass::class, 'users/', startAfter: 'users/02');

                $this->assertTrue($results->valid());
                $this->assertEquals('users/03', $results->current()->getId());
                $results->next();
                $this->assertTrue($results->valid());
                $this->assertEquals('users/10', $results->current()->getId());
                $results->next();
                $this->assertTrue($results->valid());
                $this->assertEquals('users/12', $results->current()->getId());
                $results->next();
                $this->assertFalse($results->valid());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
