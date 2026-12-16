<?php

namespace tests\RavenDB\Test\Issues\RavenDB_21998Test;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class DummyIndex extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from question in docs.Questions select new { question.community, question.createdAt, question.someValue }";
    }
}
