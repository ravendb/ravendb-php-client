<?php

namespace tests\RavenDB\Test\Client\Streaming\_DocumentQueryIncludeAndStreamTest;

class StepExecutions
{
    public ?string $id = null;
    /** @var StepExecution[] */
    public array $executions = [];
}
