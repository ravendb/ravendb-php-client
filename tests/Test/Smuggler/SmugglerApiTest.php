<?php

namespace tests\RavenDB\Test\Smuggler;

use DateTime;
use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Operations\GetStatisticsOperation;
use RavenDB\Documents\Smuggler\BackupUtils;
use RavenDB\Documents\Smuggler\DatabaseItemType;
use RavenDB\Documents\Smuggler\DatabaseSmuggler;
use RavenDB\Documents\Smuggler\DatabaseSmugglerExportOptions;
use RavenDB\Documents\Smuggler\DatabaseSmugglerImportOptions;
use RavenDB\Documents\Smuggler\SmugglerResult;
use tests\RavenDB\Infrastructure\Entity\Company;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;
use tests\RavenDB\Test\Client\Indexing\_IndexesFromClientTest\Users_ByName;

class SmugglerApiTest extends RemoteTestBase
{
    private string $tempDir;

    protected function setUp(): void
    {
        parent::setUp();

        $this->tempDir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'ravendb-smuggler-' . bin2hex(random_bytes(8));
        mkdir($this->tempDir);
    }

    protected function tearDown(): void
    {
        foreach (glob($this->tempDir . DIRECTORY_SEPARATOR . '*') ?: [] as $file) {
            unlink($file);
        }
        rmdir($this->tempDir);

        parent::tearDown();
    }

    public function testCanExportAndImport(): void
    {
        $file = $this->tempDir . DIRECTORY_SEPARATOR . 'export.ravendbdump';

        $store1 = $this->getDocumentStore('smuggler');
        try {
            $store2 = $this->getDocumentStore('smuggler');
            try {
                $this->storeUsersAndIndex($store1);

                $operation = $store1->smuggler()->export(new DatabaseSmugglerExportOptions(), $file);
                $operation->waitForCompletion(60);

                $this->assertFileExists($file);

                $operation = $store2->smuggler()->import(new DatabaseSmugglerImportOptions(), $file);
                $operation->waitForCompletion(60);

                $sourceStats = $store1->maintenance()->send(new GetStatisticsOperation());
                $stats = $store2->maintenance()->send(new GetStatisticsOperation());
                $this->assertEquals($sourceStats->getCountOfDocuments(), $stats->getCountOfDocuments());
                $this->assertEquals(1, $stats->getCountOfIndexes());
            } finally {
                $store2->close();
            }
        } finally {
            $store1->close();
        }
    }

    public function testShouldReturnCorrectSmugglerResult(): void
    {
        $file = $this->tempDir . DIRECTORY_SEPARATOR . 'export.ravendbdump';

        $store1 = $this->getDocumentStore('smuggler');
        try {
            $store2 = $this->getDocumentStore('smuggler');
            try {
                $this->storeUsersAndIndex($store1);

                $exportOperation = $store1->smuggler()->export(new DatabaseSmugglerExportOptions(), $file);
                $exportResult = $exportOperation->waitForCompletion(300);
                $this->assertInstanceOf(SmugglerResult::class, $exportResult);

                $stats = $store1->maintenance()->send(new GetStatisticsOperation());
                $progress = $exportResult->getProgress();

                $this->assertEquals($stats->getCountOfDocuments(), $progress->getDocuments()->getReadCount());
                $this->assertEquals($stats->getCountOfIndexes(), $progress->getIndexes()->getReadCount());
                $this->assertTrue($exportResult->getDocuments()->isProcessed());
                $this->assertGreaterThan(0, $exportResult->getLastEtag());
                $this->assertNotEmpty($exportResult->getMessages());
                $this->assertNotNull($exportResult->getDocuments()->getStartTime());

                $importOperation = $store2->smuggler()->import(new DatabaseSmugglerImportOptions(), $file);
                $importResult = $importOperation->waitForCompletion(300);
                $this->assertInstanceOf(SmugglerResult::class, $importResult);

                $stats = $store2->maintenance()->send(new GetStatisticsOperation());
                $progress = $importResult->getProgress();

                $this->assertEquals($stats->getCountOfDocuments(), $progress->getDocuments()->getReadCount());
                $this->assertEquals($stats->getCountOfIndexes(), $progress->getIndexes()->getReadCount());
            } finally {
                $store2->close();
            }
        } finally {
            $store1->close();
        }
    }

    public function testCanExportDirectlyToRemote(): void
    {
        $store1 = $this->getDocumentStore('smuggler');
        try {
            $store2 = $this->getDocumentStore('smuggler');
            try {
                $session = $store1->openSession();
                try {
                    $user1 = new User();
                    $user1->setName('Name1');
                    $user1->setLastName('LastName1');
                    $session->store($user1);

                    $user2 = new User();
                    $user2->setName('Name2');
                    $user2->setLastName('LastName2');
                    $session->store($user2);

                    $session->saveChanges();
                } finally {
                    $session->close();
                }

                $operation = $store1->smuggler()->export(new DatabaseSmugglerExportOptions(), $store2->smuggler());
                $operation->waitForCompletion(30);

                $stats = $store2->maintenance()->send(new GetStatisticsOperation());
                $this->assertEquals(3, $stats->getCountOfDocuments());
            } finally {
                $store2->close();
            }
        } finally {
            $store1->close();
        }
    }

    public function testSmugglerExportAndImportShouldWorkWithForDatabase(): void
    {
        $file = $this->tempDir . DIRECTORY_SEPARATOR . 'export.ravendbdump';

        $store1 = $this->getDocumentStore('smuggler');
        try {
            $store2 = $this->getDocumentStore('smuggler');
            try {
                $session = $store1->openSession();
                try {
                    $user = new User();
                    $user->setName('Grisha');
                    $session->store($user, 'users/1');
                    $session->saveChanges();
                } finally {
                    $session->close();
                }

                $smuggler = new DatabaseSmuggler($store1);
                $this->assertSame($smuggler, $smuggler->forDatabase(strtoupper($store1->getDatabase())));

                $operation = $smuggler->forDatabase($store1->getDatabase())->export(new DatabaseSmugglerExportOptions(), $file);
                $operation->waitForCompletion(60);

                $operation = $smuggler->forDatabase($store2->getDatabase())->import(new DatabaseSmugglerImportOptions(), $file);
                $operation->waitForCompletion(60);

                $session = $store2->openSession();
                try {
                    $this->assertEquals('Grisha', $session->load(User::class, 'users/1')->getName());
                } finally {
                    $session->close();
                }
            } finally {
                $store2->close();
            }
        } finally {
            $store1->close();
        }
    }

    public function testCanSkipTimeSeriesOnExport(): void
    {
        $file = $this->tempDir . DIRECTORY_SEPARATOR . 'export.ravendbdump';
        $baseline = new DateTime('today');

        $store1 = $this->getDocumentStore('smuggler');
        try {
            $store2 = $this->getDocumentStore('smuggler');
            try {
                $session = $store1->openSession();
                try {
                    $user1 = new User();
                    $user1->setName('Name1');
                    $session->store($user1, 'users/1');

                    $user2 = new User();
                    $user2->setName('Name2');
                    $session->store($user2, 'users/2');

                    for ($i = 0; $i < 10; $i++) {
                        $timestamp = (clone $baseline)->modify('+' . ($i * 10) . ' seconds');
                        $session->timeSeriesFor('users/1', 'Heartrate')->append($timestamp, $i, 'watches/1');
                        $session->timeSeriesFor('users/2', 'Heartrate')->append($timestamp, [$i, $i + 5], 'watches/2');
                    }

                    $session->saveChanges();
                } finally {
                    $session->close();
                }

                $exportOptions = new DatabaseSmugglerExportOptions();
                $exportOptions->setOperateOnTypes(array_values(array_filter(
                    $exportOptions->getOperateOnTypes()->getArrayCopy(),
                    fn(DatabaseItemType $type) => !$type->isTimeSeries()
                )));

                $operation = $store1->smuggler()->export($exportOptions, $file);
                $operation->waitForCompletion(60);

                $operation = $store2->smuggler()->import(new DatabaseSmugglerImportOptions(), $file);
                $operation->waitForCompletion(60);

                $stats = $store2->maintenance()->send(new GetStatisticsOperation());
                $this->assertEquals(2, $stats->getCountOfDocuments());
                $this->assertEquals(0, $stats->getCountOfTimeSeriesSegments());

                $session = $store2->openSession();
                try {
                    $user1 = $session->load(User::class, 'users/1');
                    $this->assertEquals('Name1', $user1->getName());
                    $this->assertEmpty($session->advanced()->getTimeSeriesFor($user1));
                } finally {
                    $session->close();
                }
            } finally {
                $store2->close();
            }
        } finally {
            $store1->close();
        }
    }

    public function testCanImportJustOneCollection(): void
    {
        $file = $this->tempDir . DIRECTORY_SEPARATOR . 'export.ravendbdump';

        $store1 = $this->getDocumentStore('smuggler');
        try {
            $store2 = $this->getDocumentStore('smuggler');
            try {
                $session = $store1->openSession();
                try {
                    $user = new User();
                    $user->setName('Name1');
                    $session->store($user, 'users/1');

                    $company = new Company();
                    $company->setName('HR');
                    $session->store($company, 'companies/1');

                    $session->saveChanges();
                } finally {
                    $session->close();
                }

                $exportOptions = new DatabaseSmugglerExportOptions();
                $exportOptions->setCollections(['Companies']);

                $store1->smuggler()->export($exportOptions, $file)->waitForCompletion(60);
                $store2->smuggler()->import(new DatabaseSmugglerImportOptions(), $file)->waitForCompletion(60);

                $session = $store2->openSession();
                try {
                    $this->assertNotNull($session->load(Company::class, 'companies/1'));
                    $this->assertNull($session->load(User::class, 'users/1'));
                } finally {
                    $session->close();
                }
            } finally {
                $store2->close();
            }
        } finally {
            $store1->close();
        }
    }

    public function testImportIncrementalImportsBackupFilesOfDirectory(): void
    {
        $store1 = $this->getDocumentStore('smuggler');
        try {
            $store2 = $this->getDocumentStore('smuggler');
            try {
                $session = $store1->openSession();
                try {
                    $user = new User();
                    $user->setName('Name1');
                    $session->store($user, 'users/1');
                    $session->saveChanges();
                } finally {
                    $session->close();
                }

                $fullBackup = $this->tempDir . DIRECTORY_SEPARATOR . '2026-12-10-10-00.ravendb-full-backup';
                $store1->smuggler()->export(new DatabaseSmugglerExportOptions(), $fullBackup)->waitForCompletion(60);

                $session = $store1->openSession();
                try {
                    $user = new User();
                    $user->setName('Name2');
                    $session->store($user, 'users/2');
                    $session->delete('users/1');
                    $session->saveChanges();
                } finally {
                    $session->close();
                }

                $incrementalBackup = $this->tempDir . DIRECTORY_SEPARATOR . '2026-12-10-10-05.ravendb-incremental-backup';
                $exportOptions = new DatabaseSmugglerExportOptions();
                $exportOptions->getOperateOnTypes()->append(DatabaseItemType::tombstones());
                $store1->smuggler()->export($exportOptions, $incrementalBackup)->waitForCompletion(60);

                file_put_contents($this->tempDir . DIRECTORY_SEPARATOR . 'notes.txt', 'not a backup');

                $store2->smuggler()->importIncremental(new DatabaseSmugglerImportOptions(), $this->tempDir);

                $session = $store2->openSession();
                try {
                    $this->assertNull($session->load(User::class, 'users/1'));
                    $this->assertEquals('Name2', $session->load(User::class, 'users/2')->getName());
                } finally {
                    $session->close();
                }
            } finally {
                $store2->close();
            }
        } finally {
            $store1->close();
        }
    }

    public function testCanSortBackupFiles(): void
    {
        $sorted = BackupUtils::orderBackups([
            '2018-11-08-10-47.ravendb-incremental-backup',
            '2018-11-08-10-46.ravendb-incremental-backup',
            '2018-11-08-10-46.ravendb-full-backup',
            'notes.txt',
        ]);

        $this->assertEquals([
            '2018-11-08-10-46.ravendb-full-backup',
            '2018-11-08-10-46.ravendb-incremental-backup',
            '2018-11-08-10-47.ravendb-incremental-backup',
            'notes.txt',
        ], $sorted);

        $this->assertTrue(BackupUtils::isBackupFile('a.ravendb-full-backup'));
        $this->assertTrue(BackupUtils::isBackupFile('a.ravendb-encrypted-incremental-backup'));
        $this->assertTrue(BackupUtils::isBackupFile('a.RAVENDB-INCREMENTAL-DUMP'));
        $this->assertFalse(BackupUtils::isBackupFile('a.ravendb-snapshot'));
        $this->assertFalse(BackupUtils::isBackupFile('a.ravendb-full-backup.part1'));
    }

    public function testConfigureOptionsForIncrementalImport(): void
    {
        $options = new DatabaseSmugglerImportOptions();

        $lastFileTypes = array_map('strval', DatabaseSmuggler::configureOptionsForIncrementalImport($options));
        $types = array_map('strval', $options->getOperateOnTypes()->getArrayCopy());

        $this->assertContains('Tombstones', $types);
        $this->assertContains('CompareExchangeTombstones', $types);
        $this->assertNotContains('Indexes', $types);
        $this->assertNotContains('Subscriptions', $types);
        $this->assertContains('Indexes', $lastFileTypes);
        $this->assertContains('Subscriptions', $lastFileTypes);
        $this->assertContains('Tombstones', $lastFileTypes);
    }

    public function testOptionsRequestBodyUsesServerNames(): void
    {
        $options = new DatabaseSmugglerExportOptions();
        $body = $options->toRequestBody();

        $this->assertStringContainsString('TimeSeriesDeletedRanges', $body['OperateOnTypes']);
        $this->assertArrayNotHasKey('OperateOnDatabaseRecordTypes', $body);
        $this->assertSame([], $body['Collections']);
        $this->assertNull($body['CompressionAlgorithm']);

        $options->setOperateOnTypes([]);
        $options->setOperateOnDatabaseRecordTypes(['Client']);
        $body = $options->toRequestBody();

        $this->assertEquals('None', $body['OperateOnTypes']);
        $this->assertEquals('Client', $body['OperateOnDatabaseRecordTypes']);
    }

    private function storeUsersAndIndex(DocumentStoreInterface $store): void
    {
        (new Users_ByName())->execute($store);

        $session = $store->openSession();
        try {
            $user1 = new User();
            $user1->setName('Name1');
            $user1->setLastName('LastName1');
            $session->store($user1);

            $user2 = new User();
            $user2->setName('Name2');
            $user2->setLastName('LastName2');
            $session->store($user2);

            $session->saveChanges();
        } finally {
            $session->close();
        }
    }
}
