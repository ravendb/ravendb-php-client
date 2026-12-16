<?php

namespace tests\RavenDB\Test\Issues;

use RavenDB\Documents\Smuggler\DatabaseSmugglerExportOptions;
use RavenDB\Exceptions\RavenException;
use tests\RavenDB\Infrastructure\CreateSampleDataOperation;
use tests\RavenDB\RemoteTestBase;
use Throwable;

class RavenDB_21028Test extends RemoteTestBase
{
    public function testWaitForCompletionShouldNotHangOnFailureDuringExport(): void
    {
        $file = tempnam(sys_get_temp_dir(), 'ravendb-smuggler-');
        $store = $this->getDocumentStore('smuggler');
        try {
            $store->maintenance()->send(new CreateSampleDataOperation());

            $options = new DatabaseSmugglerExportOptions();
            $options->setEncryptionKey('fakeKey');

            $failure = null;
            try {
                $store->smuggler()->export($options, $file)->waitForCompletion(10);
            } catch (Throwable $e) {
                $failure = $e;
            }

            $this->assertInstanceOf(RavenException::class, $failure);
        } finally {
            $store->close();
            @unlink($file);
        }
    }
}
