<?php

namespace tests\RavenDB\Test\Issues\RavenDB_22323Test;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class DummyIndex extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from dto in docs.Dtos select new { category = dto.category, name = dto.name, surname = dto.surname }";
    }
}
