<?php

namespace tests\RavenDB\Test\Server\Sinks;

use RavenDB\Documents\Operations\ConnectionStrings\PutConnectionStringOperation;
use RavenDB\Documents\Operations\Etl\Queue\AzureServiceBusConnectionSettings;
use RavenDB\Documents\Operations\Etl\Queue\QueueBrokerType;
use RavenDB\Documents\Operations\Etl\Queue\QueueConnectionString;
use RavenDB\Documents\Operations\Etl\Queue\RabbitMqConnectionSettings;
use RavenDB\Documents\Operations\GetOngoingTaskInfoOperation;
use RavenDB\Documents\Operations\OngoingTasks\OngoingTaskQueueSink;
use RavenDB\Documents\Operations\OngoingTasks\OngoingTaskType;
use RavenDB\Documents\Operations\QueueSink\AddQueueSinkOperation;
use RavenDB\Documents\Operations\QueueSink\AddQueueSinkOperationResult;
use RavenDB\Documents\Operations\QueueSink\AzureServiceBusSinkSource;
use RavenDB\Documents\Operations\QueueSink\QueueSinkConfiguration;
use RavenDB\Documents\Operations\QueueSink\QueueSinkProcessState;
use RavenDB\Documents\Operations\QueueSink\QueueSinkScript;
use RavenDB\Documents\Operations\QueueSink\UpdateQueueSinkCommand;
use RavenDB\Documents\Operations\QueueSink\UpdateQueueSinkOperation;
use RavenDB\Documents\Operations\QueueSink\UpdateQueueSinkOperationResult;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Exceptions\RavenException;
use RavenDB\Http\HttpRequest;
use RavenDB\Http\ServerNode;
use tests\RavenDB\RemoteTestBase;

class QueueSinkTest extends RemoteTestBase
{
    public function testErrorIfScriptIsEmpty(): void
    {
        $script = new QueueSinkScript();
        $script->setName("test");
        $script->setScript("");

        $config = $this->azureServiceBusConfig([$script]);

        $config->validate($errors);

        $this->assertEquals(["Script 'test' must not be empty"], $errors);
    }

    public function testValidationAcceptsQueueAndSubscriptionEntries(): void
    {
        $config = $this->azureServiceBusConfigWithEntries("orders", AzureServiceBusSinkSource::subscription("events", "billing"));

        $this->assertTrue($config->validate($errors));
        $this->assertEmpty($errors);
    }

    public function testValidationRejectsMalformedSubscriptionEntry(): void
    {
        $this->assertValidationError("topic;sub;extra", "invalid");
    }

    public function testValidationRejectsSubscriptionEntryWithEmptyHalf(): void
    {
        $this->assertValidationError("topic;", "invalid");
    }

    public function testValidationRejectsEmptyEntry(): void
    {
        $this->assertValidationError("", "cannot be empty");
    }

    public function testValidationRejectsBrokerTypeMismatch(): void
    {
        $config = $this->azureServiceBusConfigWithEntries("orders");
        $config->setBrokerType(QueueBrokerType::rabbitMq());

        $this->assertFalse($config->validate($errors));
        $this->assertContains("Broker type must be the same in the Queue Sink configuration and in Connection string.", $errors);
    }

    public function testAzureServiceBusSinkSourceBuildsEntries(): void
    {
        $this->assertEquals("orders", AzureServiceBusSinkSource::queue("orders"));
        $this->assertEquals("events;billing", AzureServiceBusSinkSource::subscription("events", "billing"));

        $this->expectException(IllegalArgumentException::class);
        AzureServiceBusSinkSource::subscription("events;x", "billing");
    }

    public function testTaskNamesAndProcessStateItemName(): void
    {
        $config = $this->rabbitMqConfig();
        $config->setTaskId(7);

        $this->assertEquals(7, $config->getTaskKey());
        $this->assertEquals("Queue Sink to rabbit", $config->getDefaultTaskName());
        $this->assertEquals("sink", $config->getTaskName());
        $this->assertFalse($config->isResourceIntensive());
        $this->assertEquals("values/db/queuesink/mysink/myscript", QueueSinkProcessState::generateItemName("db", "MySink", "MyScript"));
    }

    public function testUpdateQueueSinkCommandSendsConfigurationToTask(): void
    {
        $node = new ServerNode();
        $node->setUrl("http://node");
        $node->setDatabase("db");

        $request = (new UpdateQueueSinkCommand(5, $this->rabbitMqConfig()))->createRequest($node);
        $body = $request->getOptions()['json'];

        $this->assertEquals(HttpRequest::PUT, $request->getMethod());
        $this->assertEquals("http://node/databases/db/admin/queue-sink?id=5", $request->getUrl());
        $this->assertEquals("RabbitMq", $body["BrokerType"]);
        $this->assertEquals("users", $body["Scripts"][0]["Queues"][0]);
        $this->assertArrayNotHasKey("Connection", $body);
    }

    public function testCanAddAndUpdateQueueSink(): void
    {
        $store = $this->getDocumentStore();
        try {
            $connectionString = new QueueConnectionString();
            $connectionString->setName("rabbit");
            $connectionString->setBrokerType(QueueBrokerType::rabbitMq());
            $settings = new RabbitMqConnectionSettings();
            $settings->setConnectionString("amqp://guest:guest@localhost:5672/");
            $connectionString->setRabbitMqConnectionSettings($settings);
            $store->maintenance()->send(new PutConnectionStringOperation($connectionString));

            $config = $this->rabbitMqConfig();
            $config->setDisabled(true);

            try {
                /** @var AddQueueSinkOperationResult $result */
                $result = $store->maintenance()->send(new AddQueueSinkOperation($config));
            } catch (RavenException $exception) {
                $this->assertStringContainsString("license doesn't support using the queue sink feature", $exception->getMessage());
                return;
            }

            $this->assertGreaterThan(0, $result->getTaskId());

            $config->setName("renamed");
            /** @var UpdateQueueSinkOperationResult $updateResult */
            $updateResult = $store->maintenance()->send(new UpdateQueueSinkOperation($result->getTaskId(), $config));
            $this->assertNotNull($updateResult->getRaftCommandIndex());

            /** @var OngoingTaskQueueSink $taskInfo */
            $taskInfo = $store->maintenance()->send(new GetOngoingTaskInfoOperation($updateResult->getTaskId(), OngoingTaskType::queueSink()));
            $this->assertEquals("renamed", $taskInfo->getTaskName());
            $this->assertEquals("renamed", $taskInfo->getConfiguration()->getName());
        } finally {
            $store->close();
        }
    }

    private function assertValidationError(string $entry, string $expected): void
    {
        $config = $this->azureServiceBusConfigWithEntries($entry);

        $config->validate($errors);

        $this->assertNotEmpty($errors);
        $this->assertNotEmpty(array_filter($errors, fn(string $error) => str_contains($error, $expected)));
    }

    private function azureServiceBusConfigWithEntries(string ...$entries): QueueSinkConfiguration
    {
        $script = new QueueSinkScript();
        $script->setName("test");
        $script->setScript("put(this.Id, this)");
        $script->setQueues($entries);

        return $this->azureServiceBusConfig([$script]);
    }

    private function azureServiceBusConfig(array $scripts): QueueSinkConfiguration
    {
        $config = new QueueSinkConfiguration();
        $config->setName("test");
        $config->setConnectionStringName("test");
        $config->setBrokerType(QueueBrokerType::azureServiceBus());
        $config->setScripts($scripts);

        $settings = new AzureServiceBusConnectionSettings();
        $settings->setConnectionString("Endpoint=sb://example.servicebus.windows.net/;SharedAccessKeyName=fake;SharedAccessKey=ZmFrZQ==");
        $connectionString = new QueueConnectionString();
        $connectionString->setName("Foo");
        $connectionString->setBrokerType(QueueBrokerType::azureServiceBus());
        $connectionString->setAzureServiceBusConnectionSettings($settings);
        $config->initialize($connectionString);

        return $config;
    }

    private function rabbitMqConfig(): QueueSinkConfiguration
    {
        $script = new QueueSinkScript();
        $script->setName("script");
        $script->setQueues(["users"]);
        $script->setScript("put(this.Id, this)");

        $config = new QueueSinkConfiguration();
        $config->setName("sink");
        $config->setConnectionStringName("rabbit");
        $config->setBrokerType(QueueBrokerType::rabbitMq());
        $config->setScripts([$script]);

        return $config;
    }
}
