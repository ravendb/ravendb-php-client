<?php

namespace tests\RavenDB\Test\Client\Indexing\IndexesTest;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class Posts_ByTitleAndContent extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from post in docs.Posts select new { post.title, post.desc }";
    }
}
