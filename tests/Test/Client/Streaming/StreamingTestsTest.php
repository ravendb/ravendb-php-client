<?php

namespace tests\RavenDB\Test\Client\Streaming;

use tests\RavenDB\RemoteTestBase;
use tests\RavenDB\Test\Client\Streaming\_StreamingTestsTest\UserFull;
use tests\RavenDB\Test\Client\Streaming\_StreamingTestsTest\UserIndex;
use tests\RavenDB\Test\Client\Streaming\_StreamingTestsTest\UserLightweight;

class StreamingTestsTest extends RemoteTestBase
{
    public function testCanStreamUsingLuceneSelectFields(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new UserIndex())->execute($store);

            $session = $store->openSession();
            try {
                for ($i = 0; $i < 10; $i++) {
                    $user = new UserFull();
                    $user->name = 'Name ' . $i;
                    $user->description = 'Description ' . $i;
                    $session->store($user);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $this->waitForIndexing($store);

            $count = 0;
            $session = $store->openSession();
            try {
                $query = $session->advanced()->documentQuery(UserFull::class, UserIndex::class)
                    ->selectFields(UserLightweight::class);
                foreach ($session->advanced()->stream($query) as $result) {
                    $this->assertInstanceOf(UserLightweight::class, $result->getDocument());
                    $count++;
                }
            } finally {
                $session->close();
            }

            $this->assertEquals(10, $count);
        } finally {
            $store->close();
        }
    }
}
