<?php

namespace tests\RavenDB\Test\MailingList\_Troy2Test;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;
use RavenDB\Documents\Indexes\FieldIndexing;

class TesterSearch extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from testClass in docs.Testers select new { Query = new object[] { testClass.firstName, testClass.lastName, testClass.email }, testClass.firstName, testClass.lastName, testClass.email, testClass.password }";

        $this->index("Query", FieldIndexing::search());
        $this->index("firstName", FieldIndexing::default());
        $this->index("lastName", FieldIndexing::default());
        $this->index("email", FieldIndexing::default());
        $this->index("password", FieldIndexing::default());
    }

    public function getIndexName(): string
    {
        return "Tester/Search";
    }
}
