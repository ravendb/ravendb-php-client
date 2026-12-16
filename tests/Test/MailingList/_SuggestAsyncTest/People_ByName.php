<?php

namespace tests\RavenDB\Test\MailingList\_SuggestAsyncTest;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class People_ByName extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from person in docs.People select new { person.name }";

        $this->suggestion("name");
    }
}
