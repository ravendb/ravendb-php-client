<?php

namespace tests\RavenDB\Test\Issues;

use stdClass;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class RavenDB1019Test extends RemoteTestBase
{
    public function testStreamDocsShouldWork(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $user = new User();
                $user->setName('Test');
                $session->store($user);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $this->assertEquals(2, iterator_count($session->advanced()->streamStartingWith(stdClass::class, '')));
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanDisposeEarly(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                for ($i = 0; $i < 1000; $i++) {
                    $user = new User();
                    $user->setName('Test');
                    $session->store($user, 'users/' . $i);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $stream = $session->advanced()->streamStartingWith(stdClass::class, '');
                $this->assertTrue($stream->valid());
                unset($stream);

                $user = $session->load(User::class, 'users/999');
                $this->assertEquals('Test', $user->getName());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
