<?php

namespace tests\RavenDB\Test\Server\Documents\PeriodicBackup;

use RavenDB\Documents\Operations\Backups\LocalSettings;
use RavenDB\Documents\Operations\OngoingTasks\OngoingTaskType;
use RavenDB\ServerWide\Operations\Configuration\GetServerWideBackupConfigurationOperation;
use RavenDB\ServerWide\Operations\Configuration\GetServerWideBackupConfigurationsOperation;
use RavenDB\ServerWide\Operations\Configuration\PutServerWideBackupConfigurationOperation;
use RavenDB\ServerWide\Operations\Configuration\PutServerWideBackupConfigurationResponse;
use RavenDB\ServerWide\Operations\Configuration\ServerWideBackupConfiguration;
use RavenDB\ServerWide\Operations\Configuration\ServerWideBackupConfigurationArray;
use RavenDB\ServerWide\Operations\OngoingTasks\DeleteServerWideTaskOperation;
use RavenDB\Type\StringArray;
use Throwable;
use tests\RavenDB\Infrastructure\TestRunGuard;
use tests\RavenDB\RemoteTestBase;

class ServerWideBackupTest extends RemoteTestBase
{
    public function testGetServerWideBackupConfigurationForUnknownNameReturnsNull(): void
    {
        $store = $this->getDocumentStore('server_wide_backup');
        try {
            $this->assertNull($store->maintenance()->server()->send(new GetServerWideBackupConfigurationOperation('unknown-' . bin2hex(random_bytes(8)))));
            $this->assertInstanceOf(ServerWideBackupConfigurationArray::class, $store->maintenance()->server()->send(new GetServerWideBackupConfigurationsOperation()));
        } finally {
            $store->close();
        }
    }

    public function testCanStoreServerWideBackup(): void
    {
        TestRunGuard::disableTestIfLicenseNotAvailable($this);

        $store = $this->getDocumentStore('server_wide_backup');
        try {
            $putConfiguration = self::configuration();
            $putConfiguration->setDisabled(true);
            $putConfiguration->setExcludedDatabases(StringArray::fromArray([$store->getDatabase()]));

            /** @var PutServerWideBackupConfigurationResponse $result */
            $result = $store->maintenance()->server()->send(new PutServerWideBackupConfigurationOperation($putConfiguration));
            try {
                $this->assertNotEmpty($result->getName());
                $this->assertGreaterThan(0, $result->getRaftCommandIndex());

                /** @var ServerWideBackupConfiguration $configuration */
                $configuration = $store->maintenance()->server()->send(new GetServerWideBackupConfigurationOperation($result->getName()));
                $this->assertEquals($result->getName(), $configuration->getName());
                $this->assertTrue($configuration->isDisabled());
                $this->assertEquals($putConfiguration->getFullBackupFrequency(), $configuration->getFullBackupFrequency());
                $this->assertEquals($putConfiguration->getIncrementalBackupFrequency(), $configuration->getIncrementalBackupFrequency());
                $this->assertEquals($putConfiguration->getLocalSettings()->getFolderPath(), $configuration->getLocalSettings()->getFolderPath());
                $this->assertEquals([$store->getDatabase()], $configuration->getExcludedDatabases()->getArrayCopy());
                $this->assertTrue($configuration->getBackupType()->isBackup());

                $names = array_map(
                    fn(ServerWideBackupConfiguration $c) => $c->getName(),
                    $store->maintenance()->server()->send(new GetServerWideBackupConfigurationsOperation())->getArrayCopy()
                );
                $this->assertContains($result->getName(), $names);
            } finally {
                $store->maintenance()->server()->send(new DeleteServerWideTaskOperation($result->getName(), OngoingTaskType::backup()));
            }

            $this->assertNull($store->maintenance()->server()->send(new GetServerWideBackupConfigurationOperation($result->getName())));
        } finally {
            $store->close();
        }
    }

    public function testFailToAddNullOrEmptyDatabaseNames(): void
    {
        TestRunGuard::disableTestIfLicenseNotAvailable($this);

        $store = $this->getDocumentStore('server_wide_backup');
        try {
            foreach ([[''], [' ']] as $excludedDatabases) {
                $configuration = self::configuration();
                $configuration->setExcludedDatabases(StringArray::fromArray($excludedDatabases));

                try {
                    $store->maintenance()->server()->send(new PutServerWideBackupConfigurationOperation($configuration));
                    $this->fail("Expected an exception");
                } catch (Throwable $exception) {
                    $this->assertStringContainsString("ExcludedDatabases cannot contain null or empty database names", $exception->getMessage());
                }
            }
        } finally {
            $store->close();
        }
    }

    private static function configuration(): ServerWideBackupConfiguration
    {
        $localSettings = new LocalSettings();
        $localSettings->setFolderPath('/tmp/ravendb-php-backup-' . bin2hex(random_bytes(8)));

        $configuration = new ServerWideBackupConfiguration();
        $configuration->setFullBackupFrequency("0 2 * * 0");
        $configuration->setIncrementalBackupFrequency("0 2 * * 1");
        $configuration->setLocalSettings($localSettings);
        return $configuration;
    }
}
