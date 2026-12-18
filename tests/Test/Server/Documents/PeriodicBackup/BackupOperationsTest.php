<?php

namespace tests\RavenDB\Test\Server\Documents\PeriodicBackup;

use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Operations\Backups\BackupCommand;
use RavenDB\Documents\Operations\Backups\BackupConfiguration;
use RavenDB\Documents\Operations\Backups\BackupOperation;
use RavenDB\Documents\Operations\Backups\BackupResult;
use RavenDB\Documents\Operations\Backups\DelayBackupOperation;
use RavenDB\Documents\Operations\Backups\GetPeriodicBackupStatusOperation;
use RavenDB\Documents\Operations\Backups\GetPeriodicBackupStatusOperationResult;
use RavenDB\Documents\Operations\Backups\LocalSettings;
use RavenDB\Documents\Operations\Backups\PeriodicBackupConfiguration;
use RavenDB\Documents\Operations\Backups\RestoreBackupConfiguration;
use RavenDB\Documents\Operations\Backups\RestoreBackupConfigurationBase;
use RavenDB\Documents\Operations\Backups\RestoreFromAzureConfiguration;
use RavenDB\Documents\Operations\Backups\RestoreFromGoogleCloudConfiguration;
use RavenDB\Documents\Operations\Backups\RestoreFromS3Configuration;
use RavenDB\Documents\Operations\Backups\RetentionPolicy;
use RavenDB\Documents\Operations\Backups\Sharding\GetShardedPeriodicBackupStatusOperation;
use RavenDB\Documents\Operations\Backups\StartBackupOperation;
use RavenDB\Documents\Operations\Backups\UpdatePeriodicBackupOperation;
use RavenDB\Documents\Operations\CompareExchange\GetCompareExchangeValueOperation;
use RavenDB\Documents\Operations\CompareExchange\PutCompareExchangeValueOperation;
use RavenDB\Documents\Operations\Identities\GetIdentitiesOperation;
use RavenDB\Documents\Operations\Identities\SeedIdentityForOperation;
use RavenDB\Documents\Operations\Operation;
use RavenDB\Documents\Operations\OperationIdResult;
use RavenDB\Exceptions\IllegalStateException;
use RavenDB\ServerWide\Operations\DeleteDatabasesOperation;
use RavenDB\ServerWide\Operations\RestoreBackupOperation;
use RavenDB\ServerWide\Operations\RestoreResult;
use RavenDB\Type\Duration;
use Throwable;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\Infrastructure\TestRunGuard;
use tests\RavenDB\RemoteTestBase;

class BackupOperationsTest extends RemoteTestBase
{
    public function testCanBackupAndRestoreDocumentsCompareExchangeAndIdentities(): void
    {
        $store = $this->getDocumentStore('backup');
        try {
            $session = $store->openSession();
            try {
                $user = new User();
                $user->setName('EGR');
                $session->store($user, 'users/1');
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $store->operations()->send(new PutCompareExchangeValueOperation('dog', 'Woof', 0));
            $store->maintenance()->send(new SeedIdentityForOperation('users', 7));

            $config = new BackupConfiguration();
            $config->setLocalSettings(self::localSettings());

            $backupResult = $this->runOneTimeBackup($store, $config);
            $this->assertEquals(1, $backupResult->getDocuments()->getReadCount());
            $this->assertEquals(1, $backupResult->getCompareExchange()->getReadCount());
            $this->assertTrue($backupResult->getS3Backup()->isSkipped());
            $this->assertNotEmpty($backupResult->getLocalBackup()->getBackupDirectory());

            $restoreConfiguration = new RestoreBackupConfiguration();
            $restoreConfiguration->setBackupLocation($config->getLocalSettings()->getFolderPath() . '/' . $backupResult->getLocalBackup()->getBackupDirectory());

            $this->restoreAndAssert($store, $restoreConfiguration, function (string $database, RestoreResult $restoreResult) use ($store) {
                $this->assertEquals(1, $restoreResult->getDocuments()->getReadCount());
                $this->assertEquals(1, $restoreResult->getCompareExchange()->getReadCount());
                $this->assertEquals(1, $restoreResult->getFiles()->getFileCount());

                $session = $store->openSession($database);
                try {
                    $this->assertEquals('EGR', $session->load(User::class, 'users/1')->getName());
                } finally {
                    $session->close();
                }

                $value = $store->operations()->forDatabase($database)->send(new GetCompareExchangeValueOperation(null, 'dog'));
                $this->assertEquals('Woof', $value->getValue());

                $identities = $store->maintenance()->forDatabase($database)->send(new GetIdentitiesOperation());
                $this->assertEquals(7, $identities['users|']);
            });
        } finally {
            $store->close();
        }
    }

    public function testOneTimeBackupWithInvalidConfigurationShouldThrow(): void
    {
        $config = new BackupConfiguration();

        $this->expectException(IllegalStateException::class);
        new BackupOperation($config);
    }

    public function testManualBackupWhenDefinesNoDestinationsShouldThrowOnServerAsWell(): void
    {
        $store = $this->getDocumentStore('backup');
        try {
            $exception = $this->catchThrowable(fn() => $store->getRequestExecutor()->execute(new BackupCommand(new BackupConfiguration())));

            $this->assertStringContainsString("The backup configuration target no destinations", $exception->getMessage());
        } finally {
            $store->close();
        }
    }

    public function testPeriodicBackupWhenEnabledAndDefinesNoDestinationsShouldThrow(): void
    {
        $store = $this->getDocumentStore('backup');
        try {
            $config = self::periodicBackupConfiguration(null);

            $this->assertFalse($config->validateDestinations($message));
            $exception = $this->catchThrowable(fn() => $store->maintenance()->send(new UpdatePeriodicBackupOperation($config)));

            $this->assertStringContainsString($message, $exception->getMessage());
        } finally {
            $store->close();
        }
    }

    public function testRetentionConfigurationValidation(): void
    {
        $store = $this->getDocumentStore('backup');
        try {
            $retentionPolicy = new RetentionPolicy();
            $retentionPolicy->setMinimumBackupAgeToKeep(Duration::ofHours(12));
            $config = self::periodicBackupConfiguration(self::localSettings());
            $config->setIncrementalBackupFrequency("30 3 L * ?");
            $config->setRetentionPolicy($retentionPolicy);

            $exception = $this->catchThrowable(fn() => $store->maintenance()->send(new UpdatePeriodicBackupOperation($config)));

            $this->assertStringContainsString("MinimumBackupAgeToKeep must be bigger than one day", $exception->getMessage());
        } finally {
            $store->close();
        }
    }

    public function testRestoreS3SettingsValidation(): void
    {
        $restoreConfiguration = new RestoreFromS3Configuration();
        $settings = $restoreConfiguration->getSettings();

        $this->assertRestoreFails($restoreConfiguration, "AWS Access Key cannot be null or empty");

        $settings->setAwsAccessKey("test");
        $this->assertRestoreFails($restoreConfiguration, "AWS Secret Key cannot be null or empty");

        $settings->setAwsSecretKey("test");
        $this->assertRestoreFails($restoreConfiguration, "AWS Bucket Name cannot be null or empty");

        $settings->setBucketName("test");
        $this->assertRestoreFails($restoreConfiguration, "AWS Region Name cannot be null or empty");
    }

    public function testRestoreAzureSettingsValidation(): void
    {
        $restoreConfiguration = new RestoreFromAzureConfiguration();
        $settings = $restoreConfiguration->getSettings();

        $this->assertRestoreFails($restoreConfiguration, "AccountKey and SasToken cannot be both null or empty");

        $settings->setAccountKey("test");
        $this->assertRestoreFails($restoreConfiguration, "AccountName cannot be null or empty");

        $settings->setAccountName("test");
        $this->assertRestoreFails($restoreConfiguration, "StorageContainer cannot be null or empty");

        $settings->setStorageContainer("test");
        $settings->setAccountKey(null);
        $settings->setSasToken("testSasToken");
        $this->assertRestoreFails($restoreConfiguration, "SasToken isn't in the correct format");

        $settings->setAccountKey("test");
        $this->assertRestoreFails($restoreConfiguration, "AccountKey and SasToken cannot be used simultaneously");
    }

    public function testRestoreGoogleCloudSettingsValidation(): void
    {
        $restoreConfiguration = new RestoreFromGoogleCloudConfiguration();
        $settings = $restoreConfiguration->getSettings();

        $this->assertRestoreFails($restoreConfiguration, "Google Cloud Bucket name cannot be null or empty");

        $settings->setBucketName("test");
        $this->assertRestoreFails($restoreConfiguration, "Google Credentials JSON cannot be null or empty");

        $settings->setGoogleCredentialsJson("test");
        $this->assertRestoreFails($restoreConfiguration, "Wrong format for Google Credentials.");
    }

    public function testShouldThrowOnAttemptToGetShardedBackupStatusFromNonShardedDb(): void
    {
        $store = $this->getDocumentStore('backup');
        try {
            $exception = $this->catchThrowable(fn() => $store->maintenance()->send(new GetShardedPeriodicBackupStatusOperation(0)));

            $this->assertStringContainsString("Database is not sharded", $exception->getMessage());
        } finally {
            $store->close();
        }
    }

    public function testBackupStatusAndTaskOperationsForUnknownTask(): void
    {
        $store = $this->getDocumentStore('backup');
        try {
            /** @var GetPeriodicBackupStatusOperationResult $status */
            $status = $store->maintenance()->send(new GetPeriodicBackupStatusOperation(1));
            $this->assertFalse($status->isSharded());
            $this->assertNull($status->getStatus());

            $exception = $this->catchThrowable(fn() => $store->maintenance()->send(new StartBackupOperation(true, 1)));
            $this->assertStringContainsString("Backup task id: 1 doesn't exist", $exception->getMessage());

            $exception = $this->catchThrowable(fn() => $store->maintenance()->send(new DelayBackupOperation(1, Duration::ofMinutes(1))));
            $this->assertStringContainsString("Fail to delay backup task with task id '1'", $exception->getMessage());
        } finally {
            $store->close();
        }
    }

    public function testCanBackupToDirectoryWithPeriodicBackup(): void
    {
        TestRunGuard::disableTestIfLicenseNotAvailable($this);

        $store = $this->getDocumentStore('backup');
        try {
            $session = $store->openSession();
            try {
                $user = new User();
                $user->setName('oren');
                $session->store($user, 'users/1');
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $config = self::periodicBackupConfiguration(self::localSettings());
            $updateResult = $store->maintenance()->send(new UpdatePeriodicBackupOperation($config));
            $taskId = $updateResult->getTaskId();
            $this->assertGreaterThan(0, $taskId);

            /** @var OperationIdResult $startResult */
            $startResult = $store->maintenance()->send(new StartBackupOperation(true, $taskId));
            $this->assertEquals($startResult->getOperationId(), $startResult->getResult()->getOperationId());

            $status = self::waitForValue(function () use ($store, $taskId) {
                $status = $store->maintenance()->send(new GetPeriodicBackupStatusOperation($taskId))->getStatus();
                return $status?->getLastFullBackup() !== null || $status?->getError() !== null ? $status : null;
            }, true, Duration::ofSeconds(60));
            $this->assertNull($status->getError()?->getException());
            $this->assertTrue($status->isFull());
            $this->assertEquals($startResult->getOperationId(), $status->getLastOperationId());

            $restoreConfiguration = new RestoreBackupConfiguration();
            $restoreConfiguration->setBackupLocation($config->getLocalSettings()->getFolderPath() . '/' . $status->getFolderName());

            $this->restoreAndAssert($store, $restoreConfiguration, function (string $database) use ($store) {
                $session = $store->openSession($database);
                try {
                    $this->assertEquals('oren', $session->load(User::class, 'users/1')->getName());
                } finally {
                    $session->close();
                }
            });
        } finally {
            $store->close();
        }
    }

    private function runOneTimeBackup(DocumentStoreInterface $store, BackupConfiguration $config): BackupResult
    {
        /** @var OperationIdResult $operationIdResult */
        $operationIdResult = $store->maintenance()->send(new BackupOperation($config));
        $operation = new Operation(
            $store->getRequestExecutor(),
            $store->getConventions(),
            $operationIdResult->getOperationId(),
            $operationIdResult->getOperationNodeTag()
        );

        return $operation->waitForCompletion(60);
    }

    private function restoreAndAssert(DocumentStoreInterface $store, RestoreBackupConfigurationBase $restoreConfiguration, callable $assert): void
    {
        $databaseName = $store->getDatabase() . '_restored';
        $restoreConfiguration->setDatabaseName($databaseName);
        $restoreConfiguration->setDisableOngoingTasks(true);

        try {
            $restoreResult = $store->maintenance()->server()->sendAsync(new RestoreBackupOperation($restoreConfiguration))->waitForCompletion(60);

            $assert($databaseName, $restoreResult);
        } finally {
            $store->maintenance()->server()->send(new DeleteDatabasesOperation($databaseName, true));
        }
    }

    private function assertRestoreFails(RestoreBackupConfigurationBase $restoreConfiguration, string $expectedMessage): void
    {
        $store = $this->getDocumentStore('backup');
        try {
            $restoreConfiguration->setDatabaseName('restored_database-' . bin2hex(random_bytes(8)));

            $exception = $this->catchThrowable(fn() => $store->maintenance()->server()->send(new RestoreBackupOperation($restoreConfiguration)));

            $this->assertStringContainsString($expectedMessage, $exception->getMessage());
        } finally {
            $store->close();
        }
    }

    private function catchThrowable(callable $action): Throwable
    {
        try {
            $action();
        } catch (Throwable $exception) {
            return $exception;
        }

        $this->fail("Expected an exception");
    }

    private static function localSettings(): LocalSettings
    {
        $localSettings = new LocalSettings();
        // shortcut: assumes a Linux server (CI tarball, local docker), switch to a server-provided path for Windows servers
        $localSettings->setFolderPath('/tmp/ravendb-php-backup-' . bin2hex(random_bytes(8)));
        return $localSettings;
    }

    private static function periodicBackupConfiguration(?LocalSettings $localSettings): PeriodicBackupConfiguration
    {
        $config = new PeriodicBackupConfiguration();
        $config->setFullBackupFrequency("0 0 1 1 *");
        $config->setLocalSettings($localSettings);
        return $config;
    }
}
