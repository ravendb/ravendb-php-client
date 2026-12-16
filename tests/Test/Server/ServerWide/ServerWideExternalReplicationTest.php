<?php

namespace tests\RavenDB\Test\Server\ServerWide;

use RavenDB\Documents\Operations\OngoingTasks\OngoingTaskType;
use RavenDB\ServerWide\Operations\OngoingTasks\DeleteServerWideTaskOperation;
use RavenDB\ServerWide\Operations\OngoingTasks\GetServerWideExternalReplicationOperation;
use RavenDB\ServerWide\Operations\OngoingTasks\GetServerWideExternalReplicationsOperation;
use RavenDB\ServerWide\Operations\OngoingTasks\PutServerWideExternalReplicationOperation;
use RavenDB\ServerWide\Operations\OngoingTasks\ServerWideExternalReplication;
use RavenDB\ServerWide\Operations\OngoingTasks\ServerWideExternalReplicationResponse;
use RavenDB\ServerWide\Operations\OngoingTasks\ToggleServerWideTaskStateOperation;
use RavenDB\Type\Duration;
use RavenDB\Type\StringArray;
use tests\RavenDB\Infrastructure\TestRunGuard;
use tests\RavenDB\RemoteTestBase;

class ServerWideExternalReplicationTest extends RemoteTestBase
{
    public function testGetUnknownServerWideExternalReplicationReturnsNull(): void
    {
        $store = $this->getDocumentStore("server_wide");
        try {
            $this->assertNull($store->maintenance()->server()->send(new GetServerWideExternalReplicationOperation('DoesNotExist_' . uniqid())));
            $this->assertNotNull($store->maintenance()->server()->send(new GetServerWideExternalReplicationsOperation()));
        } finally {
            $store->close();
        }
    }

    public function testCanStoreToggleAndDeleteServerWideExternalReplication(): void
    {
        TestRunGuard::disableTestIfLicenseNotAvailable($this);

        $store = $this->getDocumentStore("server_wide");
        $name = 'SwReplication_' . uniqid();
        try {
            $configuration = new ServerWideExternalReplication();
            $configuration->setName($name);
            $configuration->setDisabled(true);
            $configuration->setTopologyDiscoveryUrls(StringArray::fromArray([$store->getUrls()[0]]));
            $configuration->setDelayReplicationFor(Duration::ofMinutes(3));
            $configuration->setMentorNode('A');

            /** @var ServerWideExternalReplicationResponse $response */
            $response = $store->maintenance()->server()->send(new PutServerWideExternalReplicationOperation($configuration));
            $this->assertEquals($name, $response->getName());
            $this->assertGreaterThan(0, $response->getRaftCommandIndex());

            /** @var ServerWideExternalReplication $stored */
            $stored = $store->maintenance()->server()->send(new GetServerWideExternalReplicationOperation($name));
            $this->assertNotNull($stored);
            $this->assertTrue($stored->isDisabled());
            $this->assertEquals('A', $stored->getMentorNode());
            $this->assertEquals([$store->getUrls()[0]], $stored->getTopologyDiscoveryUrls()->getArrayCopy());
            $this->assertEquals(Duration::ofMinutes(3)->toMillis(), $stored->getDelayReplicationFor()->toMillis());

            $store->maintenance()->server()->send(new ToggleServerWideTaskStateOperation($name, OngoingTaskType::replication(), false));
            $this->assertFalse($store->maintenance()->server()->send(new GetServerWideExternalReplicationOperation($name))->isDisabled());

            $store->maintenance()->server()->send(new ToggleServerWideTaskStateOperation($name, OngoingTaskType::replication(), true));
            $all = $store->maintenance()->server()->send(new GetServerWideExternalReplicationsOperation());
            $mine = array_values(array_filter($all->getArrayCopy(), fn(ServerWideExternalReplication $r) => $r->getName() == $name));
            $this->assertCount(1, $mine);
            $this->assertTrue($mine[0]->isDisabled());

            $store->maintenance()->server()->send(new DeleteServerWideTaskOperation($name, OngoingTaskType::replication()));
            $this->assertNull($store->maintenance()->server()->send(new GetServerWideExternalReplicationOperation($name)));
        } finally {
            $store->maintenance()->server()->send(new DeleteServerWideTaskOperation($name, OngoingTaskType::replication()));
            $store->close();
        }
    }
}
