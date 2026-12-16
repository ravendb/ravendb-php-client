<?php

namespace tests\RavenDB\Test\Server;

use RavenDB\ServerWide\Operations\Logs\AdminLogsConfigurationParameters;
use RavenDB\ServerWide\Operations\Logs\GetLogsConfigurationOperation;
use RavenDB\ServerWide\Operations\Logs\GetLogsConfigurationResult;
use RavenDB\ServerWide\Operations\Logs\LogFilter;
use RavenDB\ServerWide\Operations\Logs\LogFilterAction;
use RavenDB\ServerWide\Operations\Logs\LogFilterList;
use RavenDB\ServerWide\Operations\Logs\LogLevel;
use RavenDB\ServerWide\Operations\Logs\LogMode;
use RavenDB\ServerWide\Operations\Logs\LogsConfigurationParameters;
use RavenDB\ServerWide\Operations\Logs\SetLogsConfigurationOperation;
use RavenDB\ServerWide\Operations\Logs\SetLogsConfigurationParameters;
use tests\RavenDB\Infrastructure\TestRunGuard;
use tests\RavenDB\RemoteTestBase;

class LogsConfigurationTest extends RemoteTestBase
{
    public function testCanGetAndSetLogging(): void
    {
        TestRunGuard::disableTestForRaven7AndLater($this);

        $store = $this->getDocumentStore();
        try {
            try {
                $getOperation = new GetLogsConfigurationOperation();

                /** @var GetLogsConfigurationResult $logsConfig */
                $logsConfig = $store->maintenance()->server()->send($getOperation);

                $this->assertTrue($logsConfig->getCurrentMode()->isOperations());
                $this->assertTrue($logsConfig->getMode()->isOperations());

                // now try to set mode to operations and info
                $parameters = new SetLogsConfigurationParameters();
                $parameters->setMode(LogMode::information());
                $setOperation = new SetLogsConfigurationOperation($parameters);

                $store->maintenance()->server()->send($setOperation);

                $getOperation = new GetLogsConfigurationOperation();

                /** @var GetLogsConfigurationResult $logsConfig */
                $logsConfig = $store->maintenance()->server()->send($getOperation);

                $this->assertTrue($logsConfig->getCurrentMode()->isInformation());
                $this->assertTrue($logsConfig->getMode()->isOperations());
            } finally {
                // try to clean up

                $parameters = new SetLogsConfigurationParameters();
                $parameters->setMode(LogMode::operations());
                $setOperation = new SetLogsConfigurationOperation($parameters);
                $store->maintenance()->server()->send($setOperation);
            }
        } finally {
            $store->close();
        }
    }

    public function testCanGetAndSetLogsConfiguration(): void
    {
        if (!TestRunGuard::isServerVersionGreaterOrEqualThan70()) {
            $this->markTestSkipped("Logs configuration shape introduced in RavenDB 7.0");
        }

        $store = $this->getDocumentStore();
        try {
            /** @var GetLogsConfigurationResult $original */
            $original = $store->maintenance()->server()->send(new GetLogsConfigurationOperation());
            $this->assertNotNull($original->getLogs()->getPath());
            $this->assertNotNull($original->getAuditLogs());

            try {
                $filter = new LogFilter();
                $filter->setMinLevel(LogLevel::info());
                $filter->setMaxLevel(LogLevel::fatal());
                $filter->setCondition("contains('\${message}', 'RavenDB_PHP')");
                $filter->setAction(LogFilterAction::log());

                $logs = new LogsConfigurationParameters(LogLevel::debug());
                $logs->setFilters(LogFilterList::fromArray([$filter]));
                $logs->setLogFilterDefaultAction(LogFilterAction::neutral());
                $store->maintenance()->server()->send(new SetLogsConfigurationOperation($logs));

                $store->maintenance()->server()->send(new SetLogsConfigurationOperation(new AdminLogsConfigurationParameters(LogLevel::error())));

                /** @var GetLogsConfigurationResult $result */
                $result = $store->maintenance()->server()->send(new GetLogsConfigurationOperation());

                $this->assertTrue($result->getLogs()->getCurrentMinLevel()->isDebug());
                $this->assertTrue($result->getLogs()->getCurrentLogFilterDefaultAction()->isNeutral());
                $this->assertCount(1, $result->getLogs()->getCurrentFilters());
                /** @var LogFilter $currentFilter */
                $currentFilter = $result->getLogs()->getCurrentFilters()[0];
                $this->assertTrue($currentFilter->getMinLevel()->isInfo());
                $this->assertTrue($currentFilter->getMaxLevel()->isFatal());
                $this->assertEquals($filter->getCondition(), $currentFilter->getCondition());
                $this->assertTrue($currentFilter->getAction()->isLog());

                $this->assertNotNull($result->getMicrosoftLogs()->getMinLevel());
                $this->assertTrue($result->getAdminLogs()->getCurrentMinLevel()->isError());
            } finally {
                $logs = new LogsConfigurationParameters($original->getLogs()->getCurrentMinLevel());
                $logs->setFilters($original->getLogs()->getCurrentFilters());
                $logs->setLogFilterDefaultAction($original->getLogs()->getCurrentLogFilterDefaultAction());
                $store->maintenance()->server()->send(new SetLogsConfigurationOperation($logs));

                $adminLogs = new AdminLogsConfigurationParameters($original->getAdminLogs()->getCurrentMinLevel());
                $adminLogs->setFilters($original->getAdminLogs()->getCurrentFilters());
                $adminLogs->setLogFilterDefaultAction($original->getAdminLogs()->getCurrentLogFilterDefaultAction());
                $store->maintenance()->server()->send(new SetLogsConfigurationOperation($adminLogs));
            }
        } finally {
            $store->close();
        }
    }
}
