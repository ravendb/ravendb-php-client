<?php

namespace tests\RavenDB\Test\Server;

use RavenDB\Documents\Commands\GetNextOperationIdCommand;
use RavenDB\Documents\Operations\TransactionsRecording\ReplayTransactionsRecordingOperation;
use RavenDB\Exceptions\IllegalArgumentException;
use tests\RavenDB\RemoteTestBase;

class RecordingTransactionOperationsMergerTest extends RemoteTestBase
{
    public function testReplayUnsetToZeroStreamShouldThrowException(): void
    {
        $store = $this->getDocumentStore();
        try {
            $replayStream = fopen("php://memory", "w+b");
            fwrite($replayStream, str_repeat("\0", 10));
            fseek($replayStream, 5);

            $command = new GetNextOperationIdCommand();
            $store->getRequestExecutor()->execute($command);

            $this->expectException(IllegalArgumentException::class);
            $store->maintenance()->send(new ReplayTransactionsRecordingOperation($replayStream, $command->getResult()));
        } finally {
            $store->close();
        }
    }
}
