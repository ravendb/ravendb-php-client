<?php

namespace tests\RavenDB\Test\Server\Etl;

use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Operations\ConnectionStrings\GetConnectionStringsOperation;
use RavenDB\Documents\Operations\ConnectionStrings\GetConnectionStringsResult;
use RavenDB\Documents\Operations\ConnectionStrings\PutConnectionStringOperation;
use RavenDB\Documents\Operations\ConnectionStrings\PutConnectionStringResult;
use RavenDB\Documents\Operations\ConnectionStrings\RemoveConnectionStringOperation;
use RavenDB\Documents\Operations\ConnectionStrings\RemoveConnectionStringResult;
use RavenDB\Documents\Operations\Etl\RavenConnectionString;
use RavenDB\Documents\Operations\Etl\Sql\SqlConnectionString;
use tests\RavenDB\RemoteTestBase;

class ConnectionStringTest extends RemoteTestBase
{
    public function testCanAddAndRemoveConnectionStrings(): void
    {
        $store = $this->getDocumentStore();
        try {
            $raven = $this->ravenConnectionString("RavenConnectionString", "http://127.0.0.1:8080");
            $sql = $this->sqlConnectionString("SqlConnectionString", $store->getDatabase());

            $this->putConnectionStrings($store, $raven, $sql);

            /** @var GetConnectionStringsResult $result */
            $result = $store->maintenance()->send(new GetConnectionStringsOperation());
            $this->assertTrue($result->getRavenConnectionStrings()->offsetExists("RavenConnectionString"));
            $this->assertTrue($result->getSqlConnectionStrings()->offsetExists("SqlConnectionString"));

            foreach ([$raven, $sql] as $connectionString) {
                /** @var RemoveConnectionStringResult $removeResult */
                $removeResult = $store->maintenance()->send(new RemoveConnectionStringOperation($connectionString));
                $this->assertNotNull($removeResult->getRaftCommandIndex());
            }

            /** @var GetConnectionStringsResult $result */
            $result = $store->maintenance()->send(new GetConnectionStringsOperation());
            $this->assertCount(0, $result->getRavenConnectionStrings());
            $this->assertCount(0, $result->getSqlConnectionStrings());
        } finally {
            $store->close();
        }
    }

    public function testCanGetAllConnectionStrings(): void
    {
        $store = $this->getDocumentStore();
        try {
            $ravenConnectionStrings = [];
            $sqlConnectionStrings = [];
            for ($i = 0; $i < 5; $i++) {
                $ravenConnectionStrings[] = $raven = $this->ravenConnectionString("RavenConnectionString" . $i, "http://127.0.0.1:808" . $i);
                $sqlConnectionStrings[] = $sql = $this->sqlConnectionString("SqlConnectionString" . $i, $store->getDatabase());

                $this->putConnectionStrings($store, $raven, $sql);
            }

            /** @var GetConnectionStringsResult $result */
            $result = $store->maintenance()->send(new GetConnectionStringsOperation());
            $this->assertNotNull($result->getSqlConnectionStrings());
            $this->assertNotNull($result->getRavenConnectionStrings());

            for ($i = 0; $i < 5; $i++) {
                $sql = $result->getSqlConnectionStrings()["SqlConnectionString" . $i];
                $this->assertEquals($sqlConnectionStrings[$i]->getConnectionString(), $sql->getConnectionString());

                $raven = $result->getRavenConnectionStrings()["RavenConnectionString" . $i];
                $this->assertEquals($ravenConnectionStrings[$i]->getTopologyDiscoveryUrls()->getArrayCopy(), $raven->getTopologyDiscoveryUrls()->getArrayCopy());
                $this->assertEquals($ravenConnectionStrings[$i]->getDatabase(), $raven->getDatabase());
            }
        } finally {
            $store->close();
        }
    }

    public function testCanGetConnectionStringByName(): void
    {
        $store = $this->getDocumentStore();
        try {
            $raven = $this->ravenConnectionString("RavenConnectionString", "http://127.0.0.1:8080");
            $sql = $this->sqlConnectionString("SqlConnectionString", $store->getDatabase());

            $this->putConnectionStrings($store, $raven, $sql);

            /** @var GetConnectionStringsResult $resultSql */
            $resultSql = $store->maintenance()->send(new GetConnectionStringsOperation($sql->getName(), $sql->getType()));
            $this->assertCount(1, $resultSql->getSqlConnectionStrings());
            $this->assertEmpty($resultSql->getRavenConnectionStrings());

            /** @var GetConnectionStringsResult $resultRaven */
            $resultRaven = $store->maintenance()->send(new GetConnectionStringsOperation($raven->getName(), $raven->getType()));
            $this->assertEmpty($resultRaven->getSqlConnectionStrings());
            $this->assertCount(1, $resultRaven->getRavenConnectionStrings());
        } finally {
            $store->close();
        }
    }

    private function putConnectionStrings(DocumentStoreInterface $store, ...$connectionStrings): void
    {
        foreach ($connectionStrings as $connectionString) {
            /** @var PutConnectionStringResult $result */
            $result = $store->maintenance()->send(new PutConnectionStringOperation($connectionString));
            $this->assertNotNull($result->getRaftCommandIndex());
        }
    }

    private function ravenConnectionString(string $name, string $url): RavenConnectionString
    {
        $connectionString = new RavenConnectionString();
        $connectionString->setName($name);
        $connectionString->setTopologyDiscoveryUrls([$url]);
        $connectionString->setDatabase("Northwind");
        return $connectionString;
    }

    private function sqlConnectionString(string $name, string $database): SqlConnectionString
    {
        $connectionString = new SqlConnectionString();
        $connectionString->setName($name);
        $connectionString->setConnectionString("Host=127.0.0.1;Username=user;Password=pass;Database=" . $database);
        $connectionString->setFactoryName("Npgsql");
        return $connectionString;
    }
}
