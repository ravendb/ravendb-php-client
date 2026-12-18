<?php

namespace tests\RavenDB\Test\Server\Sharding;

use RavenDB\Documents\Commands\Batches\BatchOptions;
use RavenDB\Documents\Commands\Batches\DeleteCommandData;
use RavenDB\Documents\Commands\Batches\ShardedBatchOptions;
use RavenDB\Documents\Commands\Batches\SingleNodeBatchCommand;
use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\DocumentStore;
use RavenDB\Documents\Session\Querying\Sharding\QueryShardedContextBuilderInterface;
use RavenDB\Documents\Session\SessionOptions;
use RavenDB\Documents\Session\ShardedBatchBehavior;
use RavenDB\Exceptions\IllegalStateException;
use RavenDB\Exceptions\RavenException;
use RavenDB\Exceptions\Sharding\ShardedBatchBehaviorViolationException;
use RavenDB\Extensions\JsonExtensions;
use RavenDB\Http\ServerNode;
use RavenDB\ServerWide\DatabaseRecord;
use RavenDB\ServerWide\DatabaseTopology;
use RavenDB\ServerWide\GetDatabaseRecordOperation;
use RavenDB\ServerWide\Sharding\AddDatabaseShardCommand;
use RavenDB\ServerWide\Sharding\AddDatabaseShardOperation;
use RavenDB\ServerWide\Sharding\AddDatabaseShardResult;
use RavenDB\ServerWide\Sharding\AddNodeToOrchestratorTopologyCommand;
use RavenDB\ServerWide\Sharding\AddNodeToOrchestratorTopologyOperation;
use RavenDB\ServerWide\Sharding\AddPrefixedShardingSettingOperation;
use RavenDB\ServerWide\Sharding\DeletePrefixedShardingSettingOperation;
use RavenDB\ServerWide\Sharding\PrefixedShardingSetting;
use RavenDB\ServerWide\Sharding\RemoveNodeFromOrchestratorTopologyCommand;
use RavenDB\ServerWide\Sharding\RemoveNodeFromOrchestratorTopologyOperation;
use RavenDB\ServerWide\Sharding\ShardingConfiguration;
use RavenDB\ServerWide\Sharding\UpdatePrefixedShardingSettingOperation;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class ShardingOperationsTest extends RemoteTestBase
{
    protected function customizeDbRecord(DatabaseRecord &$dbRecord): void
    {
        $sharding = new ShardingConfiguration();
        $sharding->setShards([0 => new DatabaseTopology(), 1 => new DatabaseTopology()]);
        $dbRecord->setSharding($sharding);
    }

    public function testShardingConfigurationSerializesShardsAsObject(): void
    {
        $sharding = new ShardingConfiguration();
        $sharding->setShards([0 => new DatabaseTopology(), 1 => new DatabaseTopology()]);
        $record = new DatabaseRecord("db");
        $record->setSharding($sharding);

        $mapper = JsonExtensions::getDefaultEntityMapper();
        $json = $mapper->serialize($mapper->normalize($record, 'json'), 'json');

        $this->assertStringContainsString('"Shards":{"0":', $json);
    }

    public function testCanReadShardedDatabaseRecord(): void
    {
        $store = $this->getDocumentStore();
        try {
            /** @var DatabaseRecord $record */
            $record = $store->maintenance()->server()->send(new GetDatabaseRecordOperation($store->getDatabase()));

            $this->assertTrue($record->isSharded());
            $this->assertCount(2, $record->getSharding()->getShards());
            $this->assertNotNull($record->getSharding()->getOrchestrator()->getTopology());
            $this->assertNotEmpty($record->getSharding()->getBucketRanges());
        } finally {
            $store->close();
        }
    }

    public function testCanAddUpdateAndDeletePrefixedShardingSetting(): void
    {
        $store = $this->getDocumentStore();
        try {
            $setting = new PrefixedShardingSetting("users/");
            $setting->setShards([0]);
            $store->maintenance()->send(new AddPrefixedShardingSettingOperation($setting));

            $prefixed = $this->getPrefixed($store);
            $this->assertCount(1, $prefixed);
            $this->assertEquals("users/", $prefixed[0]->getPrefix());
            $this->assertEquals([0], $prefixed[0]->getShards());

            $setting->setShards([0, 1]);
            $store->maintenance()->send(new UpdatePrefixedShardingSettingOperation($setting));
            $this->assertEquals([0, 1], $this->getPrefixed($store)[0]->getShards());

            $store->maintenance()->send(new DeletePrefixedShardingSettingOperation("users/"));
            $this->assertCount(0, $this->getPrefixed($store));
        } finally {
            $store->close();
        }
    }

    public function testCanAddDatabaseShard(): void
    {
        $store = $this->getDocumentStore();
        try {
            /** @var AddDatabaseShardResult $result */
            $result = $store->maintenance()->server()->send(new AddDatabaseShardOperation($store->getDatabase()));

            $this->assertEquals($store->getDatabase(), $result->getName());
            $this->assertEquals(2, $result->getShardNumber());
            $this->assertNotNull($result->getRaftCommandIndex());
            $this->assertNotEmpty($result->getShardTopology()->getMembers());
        } finally {
            $store->close();
        }
    }

    public function testOrchestratorTopologyModificationsReachServer(): void
    {
        $store = $this->getDocumentStore();
        try {
            /** @var DatabaseRecord $record */
            $record = $store->maintenance()->server()->send(new GetDatabaseRecordOperation($store->getDatabase()));
            $node = $record->getSharding()->getOrchestrator()->getTopology()->getMembers()[0];

            try {
                $store->maintenance()->server()->send(new AddNodeToOrchestratorTopologyOperation($store->getDatabase(), $node));
                $this->fail("Expected the server to reject a node that is already an orchestrator");
            } catch (RavenException $e) {
                $this->assertStringContainsString("already part of it", $e->getMessage());
            }

            try {
                $store->maintenance()->server()->send(new RemoveNodeFromOrchestratorTopologyOperation($store->getDatabase(), $node));
                $this->fail("Expected the server to reject removing the only orchestrator");
            } catch (RavenException $e) {
                $this->assertStringContainsString("only one in the topology", $e->getMessage());
            }
        } finally {
            $store->close();
        }
    }

    public function testShardCommandsBuildUrls(): void
    {
        $node = new ServerNode();
        $node->setUrl("http://server:8080");

        $addShard = new AddDatabaseShardCommand("db 1", 3, ["A", "B"], 2, false);
        $this->assertEquals(
            "http://server:8080/admin/databases/shard?name=db%201&shardNumber=3&replicationFactor=2&dynamicNodeDistribution=false&node=A&node=B",
            $addShard->createUrl($node)
        );
        $this->assertEquals("http://server:8080/admin/databases/shard?name=db", (new AddDatabaseShardCommand("db"))->createUrl($node));

        $this->assertEquals(
            "http://server:8080/admin/databases/orchestrator?name=db&node=A",
            (new AddNodeToOrchestratorTopologyCommand("db", "A"))->createUrl($node)
        );
        $this->assertEquals(
            "http://server:8080/admin/databases/orchestrator?name=db",
            (new AddNodeToOrchestratorTopologyCommand("db"))->createUrl($node)
        );
        $this->assertEquals(
            "http://server:8080/admin/databases/orchestrator?name=db&node=A",
            (new RemoveNodeFromOrchestratorTopologyCommand("db", "A"))->createUrl($node)
        );
    }

    public function testBatchCommandSendsShardedBatchBehavior(): void
    {
        $node = new ServerNode();
        $node->setUrl("http://server:8080");
        $node->setDatabase("db");

        $options = new BatchOptions();
        $options->setShardedOptions(ShardedBatchOptions::for(ShardedBatchBehavior::transactionalSingleBucketOnly()));
        $command = new SingleNodeBatchCommand(DocumentConventions::getDefaultConventions(), [new DeleteCommandData("users/1", null)], $options);

        $this->assertStringContainsString("shardedBatchBehavior=TransactionalSingleBucketOnly", $command->createUrl($node));
        $this->assertNull(ShardedBatchOptions::for(ShardedBatchBehavior::default()));
    }

    public function testTransactionalSingleBucketOnlyRejectsMultiBucketBatch(): void
    {
        $store = $this->getDocumentStore();
        try {
            $options = new SessionOptions();
            $options->setShardedBatchBehavior(ShardedBatchBehavior::transactionalSingleBucketOnly());
            $session = $store->openSession($options);
            try {
                $this->storeUsers($session, "users/1", "users/2");
                $session->saveChanges();
                $this->fail("Expected a sharded batch behavior violation");
            } catch (ShardedBatchBehaviorViolationException $e) {
                $this->assertStringContainsString("single bucket", $e->getMessage());
            } finally {
                $session->close();
            }

            $options->setShardedBatchBehavior(ShardedBatchBehavior::nonTransactionalMultiBucket());
            $session = $store->openSession($options);
            try {
                $this->storeUsers($session, "users/1", "users/2");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $this->assertNotNull($session->load(User::class, "users/2"));
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testShardingConventionsFreezeWithStoreConventions(): void
    {
        $store = new DocumentStore();
        $store->getConventions()->getSharding()->setBatchBehavior(ShardedBatchBehavior::transactionalSingleBucketOnly());
        $store->getConventions()->freeze();

        $this->expectException(IllegalStateException::class);
        $store->getConventions()->getSharding()->setBatchBehavior(ShardedBatchBehavior::default());
    }

    public function testCanQueryWithShardContext(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $this->storeUsers($session, "users/1", "users/2", "users/3");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $query = $session->query(User::class)
                    ->shardContext(fn(QueryShardedContextBuilderInterface $builder) => $builder->byDocumentId("users/1")->byDocumentId("USERS/1"));

                $this->assertEquals(
                    ["DocumentIds" => ["users/1"], "Prefixes" => []],
                    $query->getIndexQuery()->getQueryParameters()["__shardContext"]
                );

                $ids = array_map(fn(User $user) => $user->getId(), $query->toList());
                $this->assertContains("users/1", $ids);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private function storeUsers($session, string ...$ids): void
    {
        foreach ($ids as $id) {
            $user = new User();
            $user->setName($id);
            $session->store($user, $id);
        }
    }

    private function getPrefixed($store): array
    {
        /** @var DatabaseRecord $record */
        $record = $store->maintenance()->server()->send(new GetDatabaseRecordOperation($store->getDatabase()));
        return $record->getSharding()->getPrefixed()?->getArrayCopy() ?? [];
    }
}
