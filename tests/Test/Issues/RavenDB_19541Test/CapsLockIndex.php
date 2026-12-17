<?php

namespace tests\RavenDB\Test\Issues\RavenDB_19541Test;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;
use RavenDB\Documents\Indexes\FieldStorage;

class CapsLockIndex extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from i in docs.FullDatas " .
            "let x = i.props == null ? -1 : i.props[\"nested\"] " .
            "select new { firstName = i.firstName.ToUpper(CultureInfo.InvariantCulture), age = i.age % 97, city = i.city.ToLowerInvariant(), props_nested = x }";

        $this->store("firstName", FieldStorage::yes());
        $this->store("age", FieldStorage::yes());
        $this->store("city", FieldStorage::yes());
        $this->store("props_nested", FieldStorage::yes());
    }
}
