<?php

namespace tests\RavenDB\Test\MailingList\_SubObjectPropertyTest;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;
use RavenDB\Documents\Indexes\FieldIndexing;
use RavenDB\Documents\Indexes\FieldStorage;

class Sites_ByAdminData extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from site in docs.SiteModels select new { site.id, Admin_GroupName = site.admin.groupName, Admin_Name = site.admin.name, Admin_Status = site.admin.status }";

        $this->store("Admin_GroupName", FieldStorage::yes());
        $this->store("Admin_Name", FieldStorage::yes());
        $this->store("Admin_Status", FieldStorage::yes());
        $this->index("Admin_GroupName", FieldIndexing::search());
        $this->index("Admin_Name", FieldIndexing::search());
        $this->index("Admin_Status", FieldIndexing::exact());
    }
}
