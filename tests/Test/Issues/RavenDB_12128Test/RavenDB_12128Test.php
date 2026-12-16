<?php

namespace tests\RavenDB\Test\Issues\RavenDB_12128Test;

use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class RavenDB_12128Test extends RemoteTestBase
{
    public function testCanQueryWithStartsWithAndCount(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $user = new User();
                $user->setName("Arek");
                $session->store($user);
                $session->saveChanges();

                $count = $session->query(User::class)->whereStartsWith("id", "users/")->count();
                $this->assertEquals(1, $count);

                $count = $session->advanced()->rawQuery(User::class, "from @all_docs where startsWith(id(), 'users/')")->count();
                $this->assertEquals(1, $count);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
