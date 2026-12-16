<?php

namespace tests\RavenDB\Test\Server;

use RavenDB\ServerWide\Operations\TrafficWatch\GetTrafficWatchConfigurationOperation;
use RavenDB\ServerWide\Operations\TrafficWatch\PutTrafficWatchConfigurationOperation;
use RavenDB\ServerWide\Operations\TrafficWatch\PutTrafficWatchConfigurationParameters;
use RavenDB\ServerWide\Operations\TrafficWatch\TrafficWatchMode;
use tests\RavenDB\RemoteTestBase;

class TrafficWatchConfigurationTest extends RemoteTestBase
{
    public function testCanGetAndPutTrafficWatchConfiguration(): void
    {
        $store = $this->getDocumentStore();
        try {
            /** @var PutTrafficWatchConfigurationParameters $original */
            $original = $store->maintenance()->server()->send(new GetTrafficWatchConfigurationOperation());
            $this->assertNotNull($original->getTrafficWatchMode());

            try {
                $parameters = new PutTrafficWatchConfigurationParameters();
                $parameters->setTrafficWatchMode(TrafficWatchMode::toLogFile());
                $parameters->setDatabases([$store->getDatabase()]);
                $parameters->setStatusCodes([200, 404]);
                $parameters->setMinimumResponseSizeInBytes(11);
                $parameters->setMinimumRequestSizeInBytes(22);
                $parameters->setMinimumDurationInMs(33);
                $parameters->setHttpMethods(["GET", "POST"]);
                $parameters->setChangeTypes(["Queries", "Documents"]);
                $store->maintenance()->server()->send(new PutTrafficWatchConfigurationOperation($parameters));

                /** @var PutTrafficWatchConfigurationParameters $result */
                $result = $store->maintenance()->server()->send(new GetTrafficWatchConfigurationOperation());
                $this->assertTrue($result->getTrafficWatchMode()->isToLogFile());
                $this->assertEquals([$store->getDatabase()], $result->getDatabases());
                $this->assertEquals([200, 404], $result->getStatusCodes());
                $this->assertEquals(11, $result->getMinimumResponseSizeInBytes());
                $this->assertEquals(22, $result->getMinimumRequestSizeInBytes());
                $this->assertEquals(33, $result->getMinimumDurationInMs());
                $this->assertEquals(["GET", "POST"], $result->getHttpMethods());
                $this->assertEquals(["Queries", "Documents"], $result->getChangeTypes());
            } finally {
                $store->maintenance()->server()->send(new PutTrafficWatchConfigurationOperation($original));
            }
        } finally {
            $store->close();
        }
    }
}
