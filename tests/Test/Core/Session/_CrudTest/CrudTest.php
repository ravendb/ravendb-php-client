<?php

namespace tests\RavenDB\Test\Core\Session\_CrudTest;

use RavenDB\Exceptions\Documents\Session\NonUniqueObjectException;
use RavenDB\Exceptions\IllegalStateException;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class CrudTest extends RemoteTestBase
{
    public function testDeletingEntityThatIsNotTrackedShouldThrow(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $this->expectException(IllegalStateException::class);
                $this->expectExceptionMessage(User::class . " is not associated with the session, cannot delete unknown entity instance");

                $session->delete(new User());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testDeletingEntityByIdThatIsNotTrackedShouldThrow(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $user1 = new User();
                $user1->setId("users/1");
                $user1->setName("John");
                $session->store($user1);

                $user2 = new User();
                $user2->setId("users/2");
                $user2->setName("Jonathan");
                $session->store($user2);

                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $session->delete("users/1");
                $session->delete("users/2");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $this->assertNull($session->load(User::class, "users/1"));
                $this->assertNull($session->load(User::class, "users/2"));
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testStoringDocumentWithTheSameIdInTheSameSessionShouldThrow(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $user = new User();
                $user->setId("users/1");
                $user->setName("User1");

                $session->store($user);
                $session->saveChanges();

                $user = new User();
                $user->setId("users/1");
                $user->setName("User2");

                $this->expectException(NonUniqueObjectException::class);
                $this->expectExceptionMessage("Attempted to associate a different object with id 'users/1'.");

                $session->store($user);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
