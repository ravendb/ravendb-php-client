<?php

namespace tests\RavenDB\Test\Client\Streaming;

use DateInterval;
use DateTime;
use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Exceptions\RavenException;
use tests\RavenDB\RemoteTestBase;
use tests\RavenDB\Test\Client\Streaming\_DocumentQueryIncludeAndStreamTest\ProcessStep;
use tests\RavenDB\Test\Client\Streaming\_DocumentQueryIncludeAndStreamTest\ProcessStepIndex;
use tests\RavenDB\Test\Client\Streaming\_DocumentQueryIncludeAndStreamTest\StepExecution;
use tests\RavenDB\Test\Client\Streaming\_DocumentQueryIncludeAndStreamTest\StepExecutions;

class DocumentQueryIncludeAndStreamTest extends RemoteTestBase
{
    public function testStreamDocumentQueryWithInclude(): void
    {
        $this->assertStreamingIsRejected(
            'from ProcessSteps include stepExecutionsId',
            'Document Includes are not supported by this type of query.'
        );
    }

    public function testStreamDocumentCollectionQueryWithInclude(): void
    {
        $this->assertStreamingIsRejected(
            'from ProcessSteps include stepExecutionsId',
            'Document Includes are not supported by this type of query.'
        );
    }

    public function testStreamQueryWithCounterInclude(): void
    {
        $this->assertStreamingIsRejected(
            "from ProcessSteps include counters('likes')",
            'Counter Includes are not supported by this type of query.'
        );
    }

    public function testStreamQueryWithTimeSeriesInclude(): void
    {
        $this->assertStreamingIsRejected(
            "from ProcessSteps include timeseries('Heartrate', last(1, 'day'))",
            'TimeSeries Includes are not supported by this type of query.'
        );
    }

    public function testStreamQueryWithRevisionInclude(): void
    {
        $this->assertStreamingIsRejected(
            "from ProcessSteps include revisions('stepExecutionsId')",
            'Revision Includes are not supported by this type of query.'
        );
    }

    public function testStreamQueryWithCompareExchangeInclude(): void
    {
        $this->assertStreamingIsRejected(
            "from ProcessSteps include cmpxchg('stepExecutionsId')",
            'CompareExchangeValue Includes are not supported by this type of query.'
        );
    }

    private function assertStreamingIsRejected(string $rql, string $expectedMessage): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->setupData($store);

            $session = $store->openSession();
            try {
                $query = $session->advanced()->rawQuery(ProcessStep::class, $rql);
                try {
                    foreach ($session->advanced()->stream($query) as $ignored) {
                    }
                    $this->fail('Expected streaming to be rejected');
                } catch (RavenException $e) {
                    $this->assertStringContainsString($expectedMessage, $e->getMessage());
                }
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private function setupData(DocumentStoreInterface $store): void
    {
        (new ProcessStepIndex())->execute($store);

        $session = $store->openSession();
        try {
            $currentTime = new DateTime();

            $lastGroup = new StepExecution();
            $lastGroup->executionStopTime = $currentTime;
            $lastGroup->group = 2;

            $firstGroup = new StepExecution();
            $firstGroup->executionStopTime = (clone $currentTime)->sub(new DateInterval('PT1H'));
            $firstGroup->group = 1;

            $stepExecutions = new StepExecutions();
            $stepExecutions->id = '1234/Characterization';
            $stepExecutions->executions = [$lastGroup, $firstGroup];
            $session->store($stepExecutions);

            $processStep = new ProcessStep();
            $processStep->deviceSerial = '1234';
            $processStep->stepExecutionsId = '1234/Characterization';
            $processStep->stepName = 'Characterization';
            $processStep->group = 2;
            $processStep->start = (clone $currentTime)->sub(new DateInterval('PT10M'));
            $processStep->stop = $currentTime;
            $session->store($processStep);

            $session->saveChanges();
        } finally {
            $session->close();
        }

        $this->waitForIndexing($store);
    }
}
