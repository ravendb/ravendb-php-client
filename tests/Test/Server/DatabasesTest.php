<?php

namespace tests\RavenDB\Test\Server;

use Exception;
use RavenDB\Documents\Indexes\AutoIndexDefinition;
use RavenDB\Documents\Indexes\AutoIndexFieldOptions;
use RavenDB\Documents\Operations\CompactDatabaseOperation;
use RavenDB\Documents\Operations\ToggleDatabasesStateOperation;
use RavenDB\Exceptions\ConcurrencyException;
use RavenDB\Exceptions\Database\DatabaseDisabledException;
use RavenDB\Documents\Operations\ToggleDatabasesStateParameters;
use RavenDB\Exceptions\RavenException;
use RavenDB\Http\ServerNode;
use RavenDB\ServerWide\Commands\GetNodeInfoCommand;
use RavenDB\ServerWide\Commands\GetTcpInfoCommand;
use RavenDB\ServerWide\Commands\IsDatabaseLoadedCommand;
use RavenDB\ServerWide\Commands\PutSecretKeyCommand;
use RavenDB\ServerWide\Commands\WaitForRaftIndexCommand;
use RavenDB\ServerWide\CompactSettings;
use RavenDB\ServerWide\DatabaseRecord;
use RavenDB\ServerWide\DatabaseRecordWithEtag;
use RavenDB\ServerWide\GetDatabaseRecordOperation;
use RavenDB\ServerWide\Operations\AddDatabaseNodeOperation;
use RavenDB\ServerWide\Operations\CreateDatabaseOperation;
use RavenDB\ServerWide\Operations\DatabasePutResult;
use RavenDB\ServerWide\Operations\DeleteDatabasesOperation;
use RavenDB\ServerWide\Operations\ModifyConflictSolverOperation;
use RavenDB\ServerWide\Operations\ModifyDatabaseTopologyOperation;
use RavenDB\ServerWide\Operations\PromoteDatabaseNodeOperation;
use RavenDB\ServerWide\Operations\ReorderDatabaseMembersOperation;
use RavenDB\ServerWide\Operations\SetDatabaseDynamicDistributionOperation;
use RavenDB\ServerWide\Operations\UpdateDatabaseOperation;
use RavenDB\ServerWide\Operations\UpdateUnusedDatabasesOperation;
use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\Operations\GetStatisticsOperation;
use RavenDB\ServerWide\DatabaseTopology;
use RavenDB\ServerWide\ScriptResolver;
use RavenDB\ServerWide\ScriptResolverArray;
use RavenDB\Type\StringList;
use RavenDB\ServerWide\Operations\GetServerWideOperationStateCommand;
use RavenDB\Type\Duration;
use tests\RavenDB\Infrastructure\Graph\Genre;
use tests\RavenDB\Infrastructure\TestRunGuard;
use tests\RavenDB\RemoteTestBase;
use Throwable;

class DatabasesTest extends RemoteTestBase
{
    public function testUpdatingDatabaseRecordKeepsSectionsReadFromServer(): void
    {
        $store = $this->getDocumentStore();
        $name = $store->getDatabase() . "_record";
        try {
            $expiration = new \RavenDB\Documents\Operations\Expiration\ExpirationConfiguration();
            $expiration->setDeleteFrequencyInSec(200000);
            $expiration->setMaxItemsToProcess(1234);

            $dbRecord = new DatabaseRecord($name);
            $dbRecord->setSettings(["Indexing.MapTimeoutInSec" => "77"]);
            $dbRecord->setExpiration($expiration);
            $dbRecord->setUnusedDatabaseIds(["abcdefghijklmnopqrstuv"]);
            $dbRecord->setRavenConnectionStrings([
                "raven" => ["Name" => "raven", "Database" => "other", "TopologyDiscoveryUrls" => ["http://localhost:9999"], "Type" => "Raven"]
            ]);
            $dbRecord->setQueueConnectionStrings([
                "kafka" => [
                    "Name" => "kafka",
                    "BrokerType" => "Kafka",
                    "KafkaConnectionSettings" => ["BootstrapServers" => "localhost:9092", "ConnectionOptions" => new \stdClass()],
                    "Type" => "Queue"
                ]
            ]);
            $store->maintenance()->server()->send(new CreateDatabaseOperation($dbRecord));

            /** @var DatabaseRecordWithEtag $record */
            $record = $store->maintenance()->server()->send(new GetDatabaseRecordOperation($name));
            $record->setSettings(["Indexing.MapTimeoutInSec" => "88"]);
            $store->maintenance()->server()->send(new class($record) implements \RavenDB\ServerWide\Operations\ServerOperationInterface {
                public function __construct(private readonly DatabaseRecordWithEtag $record)
                {
                }

                public function getCommand(
                    \RavenDB\Documents\Conventions\DocumentConventions $conventions
                ): \RavenDB\Http\RavenCommand
                {
                    return new \RavenDB\ServerWide\Operations\CreateDatabaseCommand($conventions, $this->record, 1, $this->record->getEtag());
                }
            });

            /** @var DatabaseRecordWithEtag $updated */
            $updated = $store->maintenance()->server()->send(new GetDatabaseRecordOperation($name));
            $this->assertSame("88", $updated->getSettings()["Indexing.MapTimeoutInSec"]);
            $this->assertSame(200000, $updated->getExpiration()->getDeleteFrequencyInSec());
            $this->assertSame(1234, $updated->getExpiration()->getMaxItemsToProcess());
            $this->assertSame(["abcdefghijklmnopqrstuv"], $updated->getUnusedDatabaseIds());
            $this->assertSame("other", $updated->getRavenConnectionStrings()["raven"]["Database"]);
            $this->assertSame(
                "localhost:9092",
                $updated->getQueueConnectionStrings()["kafka"]["KafkaConnectionSettings"]["BootstrapServers"]
            );
            $this->assertEquals($record->getSupportedFeatures(), $updated->getSupportedFeatures());
        } finally {
            $store->maintenance()->server()->send(new DeleteDatabasesOperation($name, true));
            $store->close();
        }
    }

    public function testCanDisableAndEnableDatabase(): void
    {
        $store = $this->getDocumentStore();
        try {
            $dbRecord = new DatabaseRecord("enableDisable");
            $dbRecord->setSettings(["Indexing.MapTimeoutInSec" => "77"]);
            $databaseOperation = new CreateDatabaseOperation($dbRecord);
            $store->maintenance()->server()->send($databaseOperation);

            $toggleResult = $store->maintenance()->server()->send(
                    new ToggleDatabasesStateOperation("enableDisable", true));

            $this->assertNotNull($toggleResult);

            $this->assertNotNull($toggleResult->getName());

            $disabledDatabaseRecord = $store->maintenance()->server()->send(new GetDatabaseRecordOperation("enableDisable"));

            $this->assertTrue($disabledDatabaseRecord->isDisabled());
            $this->assertSame("77", $disabledDatabaseRecord->getSettings()["Indexing.MapTimeoutInSec"] ?? null);

            // now enable database

            $toggleResult = $store->maintenance()->server()->send(
                    new ToggleDatabasesStateOperation("enableDisable", false));
            $this->assertNotNull($toggleResult);

            $this->assertNotNull($toggleResult->getName());

            $enabledDatabaseRecord = $store->maintenance()->server()->send(new GetDatabaseRecordOperation("enableDisable"));

            $this->assertFalse($enabledDatabaseRecord->isDisabled());
        } finally {
            $deleteDatabase = new DeleteDatabasesOperation("enableDisable");
            $store->maintenance()->server()->send($deleteDatabase);

            $store->close();
        }
    }

    public function testDisabledDatabaseThrowsDatabaseDisabledException(): void
    {
        $store = $this->getDocumentStore();
        try {
            try {
                $store->maintenance()->server()->send(new CreateDatabaseOperation(new DatabaseRecord($store->getDatabase())));
                throw new Exception('It should throw exception before reaching this code');
            } catch (Throwable $exception) {
                $this->assertInstanceOf(ConcurrencyException::class, $exception);
            }

            $store->maintenance()->server()->send(new ToggleDatabasesStateOperation($store->getDatabase(), true));

            $session = $store->openSession();
            try {
                $session->store(new Genre(), "genres/1");
                $session->saveChanges();
                throw new Exception('It should throw exception before reaching this code');
            } catch (Throwable $exception) {
                $this->assertInstanceOf(DatabaseDisabledException::class, $exception);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanAddNode(): void
    {
        $store = $this->getDocumentStore();
        try {
            try {
                $send = $store->maintenance()->server()->send(new AddDatabaseNodeOperation($store->getDatabase()));

                throw new Exception('It should throw exception before reaching this code');
            } catch (Throwable $exception) {
                $this->assertStringContainsString("Can't add node", $exception->getMessage());
            }
        } finally {
            $store->close();
        }
    }

    public function testServerCommandsReportNodeAndDatabaseState(): void
    {
        $store = $this->getDocumentStore();
        $name = $store->getDatabase() . "_raft";
        try {
            $server = $store->maintenance()->server();
            $this->assertSame($server->forNode("A"), $server->forNode("a"));

            /** @var DatabasePutResult $putResult */
            $putResult = $server->send(new CreateDatabaseOperation(new DatabaseRecord($name)));
            $store->getRequestExecutor()->execute(new WaitForRaftIndexCommand($putResult->getRaftCommandIndex()));

            $nodeInfoCommand = new GetNodeInfoCommand();
            $store->getRequestExecutor()->execute($nodeInfoCommand);
            $nodeInfo = $nodeInfoCommand->getResult();
            $this->assertSame("A", $nodeInfo->getNodeTag());
            $this->assertTrue($nodeInfo->getCurrentState()->isLeader());
            $this->assertTrue($nodeInfo->getServerRole()->isMember());
            $this->assertNotNull($nodeInfo->getOsInfo()->getType());
            $this->assertNotEmpty($nodeInfo->getBuildInfo()->getFullVersion());
            $this->assertNotEmpty($nodeInfo->getServerId());

            $session = $store->openSession();
            try {
                $session->load(Genre::class, "genres/1");
            } finally {
                $session->close();
            }
            $loadedCommand = new IsDatabaseLoadedCommand();
            $store->getRequestExecutor()->execute($loadedCommand);
            $this->assertSame($store->getDatabase(), $loadedCommand->getResult()->getDatabaseName());
            $this->assertTrue($loadedCommand->getResult()->isLoaded());

            $toggleResult = $server->send(new ToggleDatabasesStateOperation(new ToggleDatabasesStateParameters([$name]), true));
            $this->assertTrue($toggleResult->isDisabled());

            $compaction = new CompactSettings();
            $compaction->setDatabaseName($store->getDatabase());
            $compaction->setDocuments(true);
            $compactOperation = $server->sendAsync(new CompactDatabaseOperation($compaction));
            $stateCommand = new GetServerWideOperationStateCommand($compactOperation->getId());
            $store->getRequestExecutor()->execute($stateCommand);
            $this->assertContains($stateCommand->getResult()["Status"], ["InProgress", "Completed", "Faulted"]);
            try {
                $compactOperation->waitForCompletion(Duration::ofSeconds(60));
            } catch (RavenException) {
                // in-memory servers cannot compact
            }
        } finally {
            $store->maintenance()->server()->send(new DeleteDatabasesOperation($name, true, '', Duration::ofSeconds(30)));
            $store->close();
        }
    }

    public function testServerCommandsBuildRequests(): void
    {
        $node = new ServerNode();
        $node->setUrl("http://localhost:8080");

        $secret = (new PutSecretKeyCommand("db 1", "a2V5", true))->createRequest($node);
        $this->assertSame("http://localhost:8080/admin/secrets?name=db+1&overwrite=true", $secret->getUrl());
        $this->assertSame("a2V5", $secret->getOptions()['body']);

        $this->assertSame("http://localhost:8080/info/tcp?tag=A", (new GetTcpInfoCommand("A"))->createUrl($node));
    }

    public function testCanGetInfoAutoIndexInfo(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->samples->createMoviesData($store);

            $session = $store->openSession();
            try {
                $session->query(Genre::class)
                        ->whereEquals("name", "Fantasy")
                        ->toList();
            } finally {
                $session->close();
            }

            /** @var DatabaseRecordWithEtag $record */
            $record = $store->maintenance()->server()
                    ->send(new GetDatabaseRecordOperation($store->getDatabase()));

            $this->assertCount(1, $record->getAutoIndexes());

            $this->assertArrayHasKey("Auto/Genres/Byname", $record->getAutoIndexes());

            /** @var AutoIndexDefinition $autoIndexDefinition */
            $autoIndexDefinition = $record->getAutoIndexes()["Auto/Genres/Byname"];
            $this->assertNotNull($autoIndexDefinition);

            $this->assertTrue($autoIndexDefinition->getType()->isAutoMap());
            $this->assertEquals("Auto/Genres/Byname", $autoIndexDefinition->getName());
            $this->assertTrue($autoIndexDefinition->getPriority()->isNormal());
            $this->assertEquals("Genres", $autoIndexDefinition->getCollection());
            $this->assertCount(1, $autoIndexDefinition->getMapFields());
            $this->assertCount(0, $autoIndexDefinition->getGroupByFields());

            /** @var AutoIndexFieldOptions $fieldOptions */
            $fieldOptions = $autoIndexDefinition->getMapFields()["name"];
            $this->assertTrue($fieldOptions->getStorage()->isNo());
            $this->assertTrue($fieldOptions->getIndexing()->isDefault());
            $this->assertTrue($fieldOptions->getAggregation()->isNone());

            $this->assertNull($fieldOptions->getSpatial());
            $this->assertTrue($fieldOptions->getGroupByArrayBehavior()->isNotApplicable());

            $this->assertFalse($fieldOptions->getSuggestions());
            $this->assertFalse($fieldOptions->isNameQuoted());
        } finally {
            $store->close();
        }
    }

    public function testCanUpdateDatabaseRecord(): void
    {
        $store = $this->getDocumentStore();
        try {
            /** @var DatabaseRecordWithEtag $record */
            $record = $store->maintenance()->server()->send(new GetDatabaseRecordOperation($store->getDatabase()));
            $this->assertGreaterThan(0, $record->getEtag());

            $record->setSettings(["Indexing.MapTimeoutInSec" => "77"]);
            $store->maintenance()->server()->send(new UpdateDatabaseOperation($record, $record->getEtag()));

            /** @var DatabaseRecordWithEtag $updated */
            $updated = $store->maintenance()->server()->send(new GetDatabaseRecordOperation($store->getDatabase()));
            $this->assertSame("77", $updated->getSettings()["Indexing.MapTimeoutInSec"] ?? null);

            $this->expectException(ConcurrencyException::class);
            $store->maintenance()->server()->send(new UpdateDatabaseOperation($updated, $record->getEtag(), 1));
        } finally {
            $store->close();
        }
    }

    public function testCanModifyConflictSolver(): void
    {
        $store = $this->getDocumentStore();
        try {
            $resolver = new ScriptResolver();
            $resolver->setScript("return docs[0];");
            $scripts = new ScriptResolverArray();
            $scripts["Users"] = $resolver;

            $result = $store->maintenance()->server()->send(new ModifyConflictSolverOperation($store->getDatabase(), $scripts, true));
            $this->assertSame($store->getDatabase(), $result->getKey());
            $this->assertGreaterThan(0, $result->getRaftCommandIndex());

            $solver = $store->maintenance()->server()->send(new GetDatabaseRecordOperation($store->getDatabase()))->getConflictSolverConfig();
            $this->assertTrue($solver->isResolveToLatest());
            $this->assertSame("return docs[0];", $solver->getResolveByCollection()["Users"]->getScript());
        } finally {
            $store->close();
        }
    }

    public function testCanReorderAndModifyDatabaseTopology(): void
    {
        $store = $this->getDocumentStore();
        try {
            $server = $store->maintenance()->server();
            $members = $server->send(new GetDatabaseRecordOperation($store->getDatabase()))->getTopology()->getMembers()->getArrayCopy();

            $server->send(new ReorderDatabaseMembersOperation($store->getDatabase(), $members, true));
            $topology = $server->send(new GetDatabaseRecordOperation($store->getDatabase()))->getTopology();
            $this->assertSame($members, $topology->getPriorityOrder()->getArrayCopy());

            $result = $server->send(new ModifyDatabaseTopologyOperation($store->getDatabase(), $topology));
            $this->assertGreaterThan(0, $result->getRaftCommandIndex());
            $this->assertSame($members, $server->send(new GetDatabaseRecordOperation($store->getDatabase()))->getTopology()->getMembers()->getArrayCopy());

            $this->expectException(RavenException::class);
            $server->send(new ReorderDatabaseMembersOperation($store->getDatabase(), ["Z"]));
        } finally {
            $store->close();
        }
    }

    public function testCanPromoteDatabaseNode(): void
    {
        $store = $this->getDocumentStore();
        try {
            $server = $store->maintenance()->server();
            $node = $server->send(new GetDatabaseRecordOperation($store->getDatabase()))->getTopology()->getMembers()[0];

            $result = $server->send(new PromoteDatabaseNodeOperation($store->getDatabase(), $node));

            $this->assertSame($store->getDatabase(), $result->getName());
            $this->assertGreaterThan(0, $result->getRaftCommandIndex());
        } finally {
            $store->close();
        }
    }

    public function testCanToggleDatabaseDynamicDistribution(): void
    {
        TestRunGuard::disableTestIfLicenseNotAvailable($this);

        $store = $this->getDocumentStore();
        try {
            $server = $store->maintenance()->server();

            $server->send(new SetDatabaseDynamicDistributionOperation($store->getDatabase(), true));
            $this->assertTrue($server->send(new GetDatabaseRecordOperation($store->getDatabase()))->getTopology()->isDynamicNodesDistribution());

            $server->send(new SetDatabaseDynamicDistributionOperation($store->getDatabase(), false));
            $this->assertFalse($server->send(new GetDatabaseRecordOperation($store->getDatabase()))->getTopology()->isDynamicNodesDistribution());
        } finally {
            $store->close();
        }
    }

    public function testCanUpdateUnusedDatabaseIds(): void
    {
        $store = $this->getDocumentStore();
        try {
            $store->maintenance()->server()->send(new UpdateUnusedDatabasesOperation($store->getDatabase(), ["3y1AzEOT1kS9W5Bt3jQBQA"]));

            $databaseId = $store->maintenance()->send(new GetStatisticsOperation())->getDatabaseId();

            $this->expectException(RavenException::class);
            $store->maintenance()->server()->send(new UpdateUnusedDatabasesOperation($store->getDatabase(), [$databaseId], true));
        } finally {
            $store->close();
        }
    }

    public function testDatabaseAdminCommandsCreateExpectedRequests(): void
    {
        $conventions = new DocumentConventions();
        $node = new ServerNode();
        $node->setUrl("http://node");

        $topology = new DatabaseTopology();
        $topology->setMembers(StringList::fromArray(["A"]));

        $cases = [
            [new ModifyConflictSolverOperation("db", null, true), "/admin/replication/conflicts/solver?name=db", ["ResolveByCollection" => null, "ResolveToLatest" => true]],
            [new ModifyDatabaseTopologyOperation("db", $topology), "/admin/databases/topology/modify?name=db", null],
            [new PromoteDatabaseNodeOperation("db", "B"), "/admin/databases/promote?name=db&node=B", null],
            [new ReorderDatabaseMembersOperation("db", ["B", "A"], true), "/admin/databases/reorder?name=db", ["MembersOrder" => ["B", "A"], "Fixed" => true]],
            [new SetDatabaseDynamicDistributionOperation("db", true), "/admin/databases/dynamic-node-distribution?name=db&enable=true", null],
            [new SetDatabaseDynamicDistributionOperation("db", false), "/admin/databases/dynamic-node-distribution?name=db&enable=false", null],
            [new UpdateUnusedDatabasesOperation("db", ["x", "x", "y"]), "/admin/databases/unused-ids?name=db", ["DatabaseIds" => ["x", "y"], "Validate" => false]],
            [new UpdateUnusedDatabasesOperation("db", ["x"], true), "/admin/databases/unused-ids?name=db&validate=true", ["DatabaseIds" => ["x"], "Validate" => true]],
        ];

        foreach ($cases as [$operation, $path, $body]) {
            $request = $operation->getCommand($conventions)->createRequest($node);

            $this->assertSame("POST", $request->getMethod());
            $this->assertSame("http://node" . $path, $request->getUrl());
            if ($body !== null) {
                $this->assertSame($body, $request->getOptions()["json"]);
            }
        }

        $topologyRequest = (new ModifyDatabaseTopologyOperation("db", $topology))->getCommand($conventions)->createRequest($node);
        $this->assertSame(["A"], $topologyRequest->getOptions()["json"]["Members"]);

        $record = new DatabaseRecord("db");
        $record->setTopology($topology);
        $updateRequest = (new UpdateDatabaseOperation($record, 5))->getCommand($conventions)->createRequest($node);
        $this->assertSame("PUT", $updateRequest->getMethod());
        $this->assertSame("http://node/admin/databases?name=db&replicationFactor=1", $updateRequest->getUrl());
        $this->assertSame("\"5\"", $updateRequest->getFirstHeader("ETag"));
    }
}
