<?php

namespace tests\RavenDB\Test\Issues\RavenDB1261Test;

use tests\RavenDB\RemoteTestBase;

class RavenDB1261Test extends RemoteTestBase
{
    public function testRun(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new StudentIndex())->execute($store);

            $session = $store->openSession();
            try {
                $student = new Student();
                $student->setEmail('support@hibernatingrhinos.com');
                $session->store($student);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $this->waitForIndexing($store);

            $session = $store->openSession();
            try {
                $stream = $session->advanced()->stream($session->query(Student::class, StudentIndex::class));

                $this->assertNotNull($stream->current()->getId());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
