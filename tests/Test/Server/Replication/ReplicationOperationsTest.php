<?php

namespace tests\RavenDB\Test\Server\Replication;

use RavenDB\Documents\Operations\OngoingTasks\GetPullReplicationTasksInfoCommand;
use RavenDB\Documents\Operations\Replication\ExternalReplication;
use RavenDB\Documents\Operations\Replication\GetReplicationHubAccessOperation;
use RavenDB\Documents\Operations\Replication\PullReplicationAsSink;
use RavenDB\Documents\Operations\Replication\PullReplicationDefinition;
use RavenDB\Documents\Operations\Replication\PullReplicationMode;
use RavenDB\Documents\Operations\Replication\PutPullReplicationAsHubOperation;
use RavenDB\Documents\Operations\Replication\RegisterReplicationHubAccessCommand;
use RavenDB\Documents\Operations\Replication\ReplicationHubAccess;
use RavenDB\Documents\Operations\Replication\UpdateExternalReplicationCommand;
use RavenDB\Documents\Operations\Replication\UpdatePullReplicationAsSinkCommand;
use RavenDB\Documents\Operations\Replication\UpdatePullReplicationAsSinkOperation;
use RavenDB\Documents\Operations\Replication\UpdatePullReplicationDefinitionCommand;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Exceptions\IllegalStateException;
use RavenDB\Http\HttpRequest;
use RavenDB\Http\ServerNode;
use RavenDB\Type\Duration;
use tests\RavenDB\RemoteTestBase;

class ReplicationOperationsTest extends RemoteTestBase
{
    private static function serverNode(): ServerNode
    {
        $node = new ServerNode();
        $node->setUrl("http://localhost:8080");
        $node->setDatabase("db");

        return $node;
    }

    public function testExternalReplicationRequestWrapsWatcher(): void
    {
        $watcher = new ExternalReplication("target", "cs");
        $watcher->setUrl("http://localhost:8080/");
        $watcher->setDelayReplicationFor(Duration::ofMinutes(5));

        /** @var HttpRequest $request */
        $request = (new UpdateExternalReplicationCommand($watcher))->createRequest(self::serverNode());

        $this->assertEquals(HttpRequest::POST, $request->getMethod());
        $this->assertStringEndsWith("/databases/db/admin/tasks/external-replication", $request->getUrl());
        $this->assertEquals([
            'Database' => 'target',
            'Url' => 'http://localhost:8080',
            'Disabled' => false,
            'Type' => 'External',
            'TaskId' => 0,
            'Name' => null,
            'MentorNode' => null,
            'PinToMentorNode' => false,
            'ConnectionStringName' => 'cs',
            'DelayReplicationFor' => '00:05:00',
        ], $request->getOptions()['json']['Watcher']);
    }

    public function testSinkRequestNormalizesPathsAndDropsCertificateWhenServerCertificateIsUsed(): void
    {
        $sink = new PullReplicationAsSink("target", "cs", "hub");
        $sink->setMode(PullReplicationMode::hubToSinkAndSinkToHub());
        $sink->setAllowedHubToSinkPaths([" users/* ", "", "orders/1"]);

        /** @var HttpRequest $request */
        $request = (new UpdatePullReplicationAsSinkCommand($sink, true))->createRequest(self::serverNode());
        $json = $request->getOptions()['json']['PullReplicationAsSink'];

        $this->assertStringEndsWith("/databases/db/admin/tasks/sink-pull-replication", $request->getUrl());
        $this->assertEquals('PullAsSink', $json['Type']);
        $this->assertEquals('HubToSink, SinkToHub', $json['Mode']);
        $this->assertEquals('hub', $json['HubName']);
        $this->assertEquals(["users/*", "orders/1"], $json['AllowedHubToSinkPaths']);
        $this->assertArrayNotHasKey('CertificateWithPrivateKey', $json);

        $json = (new UpdatePullReplicationAsSinkCommand($sink))->createReplicationJson();
        $this->assertArrayHasKey('CertificateWithPrivateKey', $json);
    }

    public function testSinkOperationValidatesArguments(): void
    {
        $sink = new PullReplicationAsSink("target", "cs", "hub");
        $sink->setCertificateWithPrivateKey("abc");

        $this->expectException(IllegalArgumentException::class);
        new UpdatePullReplicationAsSinkOperation($sink, true);
    }

    public function testSinkWithoutHubNameCannotBeSerialized(): void
    {
        $this->expectException(IllegalArgumentException::class);
        (new PullReplicationAsSink("target", "cs"))->toJson();
    }

    public function testInvalidWildcardPathIsRejected(): void
    {
        $access = new ReplicationHubAccess();
        $access->setName("access");
        $access->setAllowedSinkToHubPaths(["users*"]);

        $this->expectException(IllegalStateException::class);
        (new RegisterReplicationHubAccessCommand("hub", $access))->createRequest(self::serverNode());
    }

    public function testHubDefinitionRequestAndResponse(): void
    {
        $definition = new PullReplicationDefinition("hub", Duration::ofSeconds(30));
        $definition->setWithFiltering(true);

        /** @var HttpRequest $request */
        $request = (new UpdatePullReplicationDefinitionCommand($definition))->createRequest(self::serverNode());

        $this->assertEquals(HttpRequest::PUT, $request->getMethod());
        $this->assertStringEndsWith("/databases/db/admin/tasks/pull-replication/hub", $request->getUrl());
        $this->assertEquals([
            'Name' => 'hub',
            'TaskId' => 0,
            'Disabled' => false,
            'MentorNode' => null,
            'PinToMentorNode' => false,
            'DelayReplicationFor' => '00:00:30',
            'Mode' => 'HubToSink',
            'WithFiltering' => true,
            'PreventDeletionsMode' => 'None',
        ], $request->getOptions()['json']);

        $command = new GetPullReplicationTasksInfoCommand(1);
        $command->setResponse('{"Definition":{"Name":"hub","TaskId":5,"Mode":"HubToSink, SinkToHub","PreventDeletionsMode":"PreventSinkToHubDeletions"},'
            . '"OngoingTasks":[{"TaskId":5,"TaskType":"PullReplicationAsHub","DestinationDatabase":"db"}]}', false);

        $result = $command->getResult();
        $this->assertEquals(5, $result->getDefinition()->getTaskId());
        $this->assertTrue($result->getDefinition()->getMode()->hasFlag(PullReplicationMode::sinkToHub()));
        $this->assertTrue($result->getDefinition()->getPreventDeletionsMode()->isPreventSinkToHubDeletions());
        $this->assertEquals("db", $result->getOngoingTasks()[0]->getDestinationDatabase());
    }

    public function testPutHubRequiresName(): void
    {
        $this->expectException(IllegalArgumentException::class);
        new PutPullReplicationAsHubOperation("");
    }

    public function testGetReplicationHubAccessOfUnknownHubIsEmpty(): void
    {
        $store = $this->getDocumentStore();
        try {
            $accesses = $store->maintenance()->send(new GetReplicationHubAccessOperation("no-such-hub"));

            $this->assertCount(0, $accesses);
        } finally {
            $store->close();
        }
    }
}
