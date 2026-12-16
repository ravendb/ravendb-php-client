<?php

namespace tests\RavenDB\Test\MailingList\_Asger2Test;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class Roots_ByUserId extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from e in docs.Roots select new { User_Id = e.user.id }";
    }
}
