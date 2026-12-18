<?php

namespace tests\RavenDB\Test\Server\OngoingTasks;

use PHPUnit\Framework\TestCase;
use RavenDB\Documents\Operations\GetOngoingTaskInfoCommand;
use RavenDB\Documents\Operations\OngoingTasks\OngoingTask;
use RavenDB\Documents\Operations\OngoingTasks\OngoingTaskCdcSink;
use RavenDB\Documents\Operations\OngoingTasks\OngoingTaskQueueSink;
use RavenDB\Documents\Operations\OngoingTasks\OngoingTaskSnowflakeEtlDetails;
use RavenDB\Documents\Operations\OngoingTasks\OngoingTaskSubscription;
use RavenDB\Documents\Operations\OngoingTasks\OngoingTaskType;

class GetOngoingTaskInfoTest extends TestCase
{
    public function testReadsSnowflakeEtlTaskInfo(): void
    {
        /** @var OngoingTaskSnowflakeEtlDetails $task */
        $task = $this->readTaskInfo(OngoingTaskType::snowflakeEtl(), [
            "TaskId" => 7,
            "TaskName" => "snowflake",
            "TaskType" => "SnowflakeEtl",
            "TaskState" => "Enabled",
            "ConnectionStringName" => "sf",
            "ConnectionString" => "account=acme;user=etl",
            "Configuration" => [
                "Name" => "snowflake",
                "ConnectionStringName" => "sf",
                "EtlType" => "Snowflake",
                "CommandTimeout" => 30,
                "Transforms" => [["Name" => "orders", "Collections" => ["Orders"], "Script" => "loadToOrders(this)"]],
                "SnowflakeTables" => [["TableName" => "Orders", "DocumentIdColumn" => "Id", "InsertOnlyMode" => true]],
            ],
        ]);

        $this->assertInstanceOf(OngoingTaskSnowflakeEtlDetails::class, $task);
        $this->assertTrue($task->getTaskType()->isSnowflakeEtl());
        $this->assertEquals("sf", $task->getConnectionStringName());
        $this->assertEquals("account=acme;user=etl", $task->getConnectionString());
        $this->assertEquals(30, $task->getConfiguration()->getCommandTimeout());
        $this->assertEquals("loadToOrders(this)", $task->getConfiguration()->getTransforms()[0]->getScript());
        $table = $task->getConfiguration()->getSnowflakeTables()[0];
        $this->assertEquals("Orders", $table->getTableName());
        $this->assertEquals("Id", $table->getDocumentIdColumn());
        $this->assertTrue($table->isInsertOnlyMode());
    }

    public function testReadsSubscriptionArchivedDataProcessingBehavior(): void
    {
        /** @var OngoingTaskSubscription $task */
        $task = $this->readTaskInfo(OngoingTaskType::subscription(), [
            "TaskId" => 3,
            "TaskType" => "Subscription",
            "SubscriptionName" => "archived",
            "Query" => "from Orders",
            "ArchivedDataProcessingBehavior" => "ArchivedOnly",
        ]);

        $this->assertTrue($task->getArchivedDataProcessingBehavior()->isArchivedOnly());

        /** @var OngoingTaskSubscription $task */
        $task = $this->readTaskInfo(OngoingTaskType::subscription(), [
            "TaskId" => 3,
            "TaskType" => "Subscription",
            "ArchivedDataProcessingBehavior" => null,
        ]);

        $this->assertNull($task->getArchivedDataProcessingBehavior());
    }

    public function testReadsSinkConfigurations(): void
    {
        /** @var OngoingTaskQueueSink $queueSink */
        $queueSink = $this->readTaskInfo(OngoingTaskType::queueSink(), [
            "TaskId" => 4,
            "TaskType" => "QueueSink",
            "BrokerType" => "RabbitMq",
            "Configuration" => [
                "Name" => "rabbit-sink",
                "ConnectionStringName" => "rabbit",
                "BrokerType" => "RabbitMq",
                "Scripts" => [["Name" => "users", "Queues" => ["users"], "Script" => "put(this.Id, this)"]],
            ],
        ]);

        $this->assertEquals("rabbit-sink", $queueSink->getConfiguration()->getName());
        $this->assertTrue($queueSink->getConfiguration()->getBrokerType()->isRabbitMq());
        $this->assertEquals(["users"], $queueSink->getConfiguration()->getScripts()[0]->getQueues());

        /** @var OngoingTaskCdcSink $cdcSink */
        $cdcSink = $this->readTaskInfo(OngoingTaskType::cdcSink(), [
            "TaskId" => 5,
            "TaskType" => "CdcSink",
            "Configuration" => [
                "Name" => "cdc",
                "ConnectionStringName" => "TestSql",
                "SkipInitialLoad" => true,
                "Tables" => [[
                    "SourceTableName" => "customers",
                    "CollectionName" => "Customers",
                    "PrimaryKeyColumns" => ["id"],
                    "Columns" => [["Column" => "name", "Name" => "Name"]],
                ]],
            ],
        ]);

        $this->assertEquals("cdc", $cdcSink->getConfiguration()->getName());
        $this->assertTrue($cdcSink->getConfiguration()->isSkipInitialLoad());
        $this->assertEquals("customers", $cdcSink->getConfiguration()->getTables()[0]->getSourceTableName());
    }

    private function readTaskInfo(OngoingTaskType $type, array $serverResponse): OngoingTask
    {
        $command = new GetOngoingTaskInfoCommand($serverResponse["TaskId"], $type);
        $command->setResponse(json_encode($serverResponse), false);
        return $command->getResult();
    }
}
