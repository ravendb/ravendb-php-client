<?php

namespace tests\RavenDB\Test\Server\Etl;

use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Operations\ConnectionStrings\GetConnectionStringsOperation;
use RavenDB\Documents\Operations\ConnectionStrings\GetConnectionStringsResult;
use RavenDB\Documents\Operations\ConnectionStrings\PutConnectionStringOperation;
use RavenDB\Documents\Operations\ConnectionStrings\PutConnectionStringResult;
use RavenDB\Documents\Operations\ConnectionStrings\RemoveConnectionStringOperation;
use RavenDB\Documents\Operations\ConnectionStrings\RemoveConnectionStringResult;
use RavenDB\Documents\Operations\Backups\LocalSettings;
use RavenDB\Documents\Operations\Backups\S3Settings;
use RavenDB\Documents\Operations\Backups\S3StorageClass;
use RavenDB\Documents\Operations\Etl\ElasticSearch\Authentication\ElasticSearchApiKeyAuthentication;
use RavenDB\Documents\Operations\Etl\ElasticSearch\Authentication\ElasticSearchAuthentication;
use RavenDB\Documents\Operations\Etl\ElasticSearch\ElasticSearchConnectionString;
use RavenDB\Documents\Operations\Etl\Olap\OlapConnectionString;
use RavenDB\Documents\Operations\Etl\Queue\AmazonSqsConnectionSettings;
use RavenDB\Documents\Operations\Etl\Queue\AmazonSqsCredentials;
use RavenDB\Documents\Operations\Etl\Queue\AzureServiceBusConnectionSettings;
use RavenDB\Documents\Operations\Etl\Queue\AzureServiceBusPasswordless;
use RavenDB\Documents\Operations\Etl\Queue\QueueBrokerType;
use RavenDB\Documents\Operations\Etl\Queue\QueueConnectionString;
use RavenDB\Documents\Operations\Etl\RavenConnectionString;
use RavenDB\Documents\Operations\Etl\Snowflake\SnowflakeConnectionString;
use RavenDB\Documents\Operations\Etl\Sql\SqlConnectionString;
use tests\RavenDB\Infrastructure\TestRunGuard;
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

    public function testCanRoundTripEtlConnectionStrings(): void
    {
        $store = $this->getDocumentStore();
        try {
            $elastic = new ElasticSearchConnectionString();
            $elastic->setName("Elastic");
            $elastic->setNodes(["http://127.0.0.1:9200"]);
            $apiKey = new ElasticSearchApiKeyAuthentication();
            $apiKey->setEncodedApiKey("ZW5jb2RlZA==");
            $authentication = new ElasticSearchAuthentication();
            $authentication->setApiKey($apiKey);
            $elastic->setAuthentication($authentication);

            $olap = new OlapConnectionString();
            $olap->setName("Olap");
            $local = new LocalSettings();
            $local->setFolderPath("/tmp/olap");
            $olap->setLocalSettings($local);
            $s3 = new S3Settings();
            $s3->setBucketName("bucket");
            $s3->setAwsRegionName("us-east-1");
            $s3->setStorageClass(S3StorageClass::standardInfrequentAccess());
            $olap->setS3Settings($s3);

            $this->putConnectionStrings($store, $elastic, $olap);

            /** @var GetConnectionStringsResult $result */
            $result = $store->maintenance()->send(new GetConnectionStringsOperation());

            /** @var ElasticSearchConnectionString $elasticResult */
            $elasticResult = $result->getElasticSearchConnectionStrings()["Elastic"];
            $this->assertEquals("Elastic", $elasticResult->getName());
            $this->assertEquals(["http://127.0.0.1:9200"], $elasticResult->getNodes()->getArrayCopy());
            $this->assertEquals("ZW5jb2RlZA==", $elasticResult->getAuthentication()->getApiKey()->getEncodedApiKey());

            /** @var OlapConnectionString $olapResult */
            $olapResult = $result->getOlapConnectionStrings()["Olap"];
            $this->assertEquals("/tmp/olap", $olapResult->getLocalSettings()->getFolderPath());
            $this->assertEquals("bucket", $olapResult->getS3Settings()->getBucketName());
            $this->assertTrue($olapResult->getS3Settings()->getStorageClass()->isStandardInfrequentAccess());

            if (TestRunGuard::isServerVersionGreaterOrEqualThan70()) {
                $queue = new QueueConnectionString();
                $queue->setName("Sqs");
                $queue->setBrokerType(QueueBrokerType::amazonSqs());
                $credentials = new AmazonSqsCredentials();
                $credentials->setAccessKey("access");
                $credentials->setSecretKey("secret");
                $credentials->setRegionName("us-east-1");
                $sqs = new AmazonSqsConnectionSettings();
                $sqs->setBasic($credentials);
                $queue->setAmazonSqsConnectionSettings($sqs);

                $this->putConnectionStrings($store, $queue);

                /** @var GetConnectionStringsResult $result */
                $result = $store->maintenance()->send(new GetConnectionStringsOperation());

                /** @var QueueConnectionString $sqsResult */
                $sqsResult = $result->getQueueConnectionStrings()["Sqs"];
                $this->assertTrue($sqsResult->getBrokerType()->isAmazonSqs());
                $this->assertEquals("us-east-1", $sqsResult->getAmazonSqsConnectionSettings()->getBasic()->getRegionName());
            }

            if (version_compare(TestRunGuard::getServerVersionAsString(), "7.2", ">=")) {
                $serviceBus = new QueueConnectionString();
                $serviceBus->setName("ServiceBus");
                $serviceBus->setBrokerType(QueueBrokerType::azureServiceBus());
                $passwordless = new AzureServiceBusPasswordless();
                $passwordless->setNamespace("ns.servicebus.windows.net");
                $serviceBusSettings = new AzureServiceBusConnectionSettings();
                $serviceBusSettings->setPasswordless($passwordless);
                $serviceBus->setAzureServiceBusConnectionSettings($serviceBusSettings);

                $this->putConnectionStrings($store, $serviceBus);

                /** @var GetConnectionStringsResult $result */
                $result = $store->maintenance()->send(new GetConnectionStringsOperation());

                /** @var QueueConnectionString $serviceBusResult */
                $serviceBusResult = $result->getQueueConnectionStrings()["ServiceBus"];
                $this->assertTrue($serviceBusResult->getBrokerType()->isAzureServiceBus());
                $this->assertEquals("ns.servicebus.windows.net", $serviceBusResult->getAzureServiceBusConnectionSettings()->getPasswordless()->getNamespace());
            }

            if (TestRunGuard::isServerVersionGreaterOrEqualThan70()) {
                $snowflake = new SnowflakeConnectionString();
                $snowflake->setName("Snowflake");
                $snowflake->setConnectionString("account=acc;user=u;password=p;db=db;schema=s");
                $this->putConnectionStrings($store, $snowflake);

                /** @var GetConnectionStringsResult $snowflakeResult */
                $snowflakeResult = $store->maintenance()->send(new GetConnectionStringsOperation("Snowflake", $snowflake->getType()));
                $this->assertEquals($snowflake->getConnectionString(), $snowflakeResult->getSnowflakeConnectionStrings()["Snowflake"]->getConnectionString());
            }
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
