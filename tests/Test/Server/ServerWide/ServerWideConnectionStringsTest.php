<?php

namespace tests\RavenDB\Test\Server\ServerWide;

use RavenDB\Documents\Operations\Etl\RavenConnectionString;
use RavenDB\Documents\Operations\Etl\Sql\SqlConnectionString;
use RavenDB\ServerWide\ConnectionStringType;
use RavenDB\ServerWide\Operations\ConnectionStrings\GetServerWideConnectionStringsOperation;
use RavenDB\ServerWide\Operations\ConnectionStrings\GetServerWideConnectionStringsResult;
use RavenDB\ServerWide\Operations\ConnectionStrings\PutServerWideConnectionStringOperation;
use RavenDB\ServerWide\Operations\ConnectionStrings\RemoveServerWideConnectionStringOperation;
use RavenDB\ServerWide\Operations\ConnectionStrings\ServerWideConnectionString;
use tests\RavenDB\Infrastructure\TestRunGuard;
use tests\RavenDB\RemoteTestBase;

class ServerWideConnectionStringsTest extends RemoteTestBase
{
    protected function setUp(): void
    {
        parent::setUp();

        $version = TestRunGuard::getServerVersion();
        if (version_compare(intval($version[0]) . '.' . intval($version[1] ?? 0), '7.2', '<')) {
            $this->markTestSkipped('Server-wide connection strings require RavenDB 7.2 or later.');
        }
    }

    public function testGetUnknownServerWideConnectionStringReturnsEmpty(): void
    {
        $store = $this->getDocumentStore("server_wide");
        try {
            /** @var GetServerWideConnectionStringsResult $result */
            $result = $store->maintenance()->server()->send(
                new GetServerWideConnectionStringsOperation('DoesNotExist_' . uniqid(), ConnectionStringType::raven())
            );

            $this->assertCount(0, $result->getResults());
        } finally {
            $store->close();
        }
    }

    public function testCanCreateGetAndRemoveServerWideConnectionStrings(): void
    {
        TestRunGuard::disableTestIfLicenseNotAvailable($this);

        $store = $this->getDocumentStore("server_wide");
        $ravenConnectionString = new RavenConnectionString();
        $ravenConnectionString->setName('SwRavenCs_' . uniqid());
        $ravenConnectionString->setDatabase('TargetDb');
        $ravenConnectionString->setTopologyDiscoveryUrls(['http://localhost:8080']);

        $sqlConnectionString = new SqlConnectionString();
        $sqlConnectionString->setName('SwSqlCs_' . uniqid());
        $sqlConnectionString->setConnectionString('Server=localhost;Database=test;');
        $sqlConnectionString->setFactoryName('System.Data.SqlClient');

        try {
            $serverWideRaven = new ServerWideConnectionString();
            $serverWideRaven->setConnectionString($ravenConnectionString);
            $serverWideRaven->setExcludedDatabases(['ExcludedDb']);

            $serverWideSql = new ServerWideConnectionString();
            $serverWideSql->setConnectionString($sqlConnectionString);

            $putResult = $store->maintenance()->server()->send(new PutServerWideConnectionStringOperation($serverWideRaven));
            $this->assertGreaterThan(0, $putResult->getRaftCommandIndex());
            $store->maintenance()->server()->send(new PutServerWideConnectionStringOperation($serverWideSql));

            /** @var GetServerWideConnectionStringsResult $result */
            $result = $store->maintenance()->server()->send(
                new GetServerWideConnectionStringsOperation($ravenConnectionString->getName(), ConnectionStringType::raven())
            );
            $this->assertCount(1, $result->getResults());
            $fetched = $result->getResults()[0];
            $this->assertEquals($ravenConnectionString->getName(), $fetched->getName());
            $this->assertTrue($fetched->getType()->isRaven());
            $this->assertEquals(['ExcludedDb'], $fetched->getExcludedDatabases());
            $this->assertInstanceOf(RavenConnectionString::class, $fetched->getConnectionString());
            $this->assertEquals('TargetDb', $fetched->getConnectionString()->getDatabase());
            $this->assertEquals('http://localhost:8080', $fetched->getConnectionString()->getTopologyDiscoveryUrls()[0]);

            $allNames = array_map(
                fn(ServerWideConnectionString $cs) => $cs->getType()->getValue() . ':' . $cs->getName(),
                $store->maintenance()->server()->send(new GetServerWideConnectionStringsOperation())->getResults()
            );
            $this->assertContains('Raven:' . $ravenConnectionString->getName(), $allNames);
            $this->assertContains('Sql:' . $sqlConnectionString->getName(), $allNames);

            $removeResult = $store->maintenance()->server()->send(new RemoveServerWideConnectionStringOperation($fetched->getConnectionString()));
            $this->assertGreaterThan(0, $removeResult->getRaftCommandIndex());

            $result = $store->maintenance()->server()->send(
                new GetServerWideConnectionStringsOperation($ravenConnectionString->getName(), ConnectionStringType::raven())
            );
            $this->assertCount(0, $result->getResults());

            $result = $store->maintenance()->server()->send(
                new GetServerWideConnectionStringsOperation($sqlConnectionString->getName(), ConnectionStringType::sql())
            );
            $this->assertCount(1, $result->getResults());
            $this->assertInstanceOf(SqlConnectionString::class, $result->getResults()[0]->getConnectionString());
        } finally {
            $store->maintenance()->server()->send(new RemoveServerWideConnectionStringOperation($ravenConnectionString));
            $store->maintenance()->server()->send(new RemoveServerWideConnectionStringOperation($sqlConnectionString));
            $store->close();
        }
    }
}
