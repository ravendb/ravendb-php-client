<?php

namespace tests\RavenDB\Test\Issues\RavenDB_1443Test;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;
use RavenDB\Documents\Indexes\FieldStorage;

class ArticleIndex extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from doc in docs.Articles select new { doc.articleBody }";

        $this->store("articleBody", FieldStorage::yes());
    }
}
