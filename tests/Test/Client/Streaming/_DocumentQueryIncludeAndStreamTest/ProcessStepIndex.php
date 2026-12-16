<?php

namespace tests\RavenDB\Test\Client\Streaming\_DocumentQueryIncludeAndStreamTest;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class ProcessStepIndex extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from step in docs.ProcessSteps " .
            "let se = LoadDocument(step.stepExecutionsId, \"StepExecutions\") " .
            "select new { " .
            "    step.deviceSerial, " .
            "    @group = step.@group, " .
            "    step.stepName, " .
            "    step.start, " .
            "    step.stop, " .
            "    latestExecution = se.executions.All(e => e.executionStopTime < step.stop), " .
            "    latestExecutionInGroup = se.executions.Where(e => e.@group == step.@group).All(e => e.executionStopTime < step.stop) " .
            "}";
    }
}
