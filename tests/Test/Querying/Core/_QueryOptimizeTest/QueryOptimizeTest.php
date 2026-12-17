<?php

namespace tests\RavenDB\Test\Querying\Core\_QueryOptimizeTest;

use tests\RavenDB\RemoteTestBase;

class QueryOptimizeTest extends RemoteTestBase
{
    public function testWillNotError(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $this->assertEmpty($session->query(BlogPost::class)->whereEquals("tags", "RavenDB")->toList());

                $this->assertEmpty($session->query(User::class)->whereEquals("email", "ayende@ayende.com")->toList());

                $this->assertEmpty($session->query(User::class)->orderBy("name")->toList());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
