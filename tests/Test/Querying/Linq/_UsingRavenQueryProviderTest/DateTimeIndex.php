<?php

namespace tests\RavenDB\Test\Querying\Linq\_UsingRavenQueryProviderTest;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class DateTimeIndex extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();
        $this->map = 'from info in docs.DateTimeInfos select new { info.timeOfDay }';
    }
}
