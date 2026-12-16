<?php

namespace tests\RavenDB\Test\MailingList\_MaximeTest;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;
use RavenDB\Documents\Indexes\FieldIndexing;

class PlacesByTermsAndLocation extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from b in docs.Places select new { name = b.name.Boost(3), terms = new { b.description, b.address }, coordinates = CreateSpatialField(b.latitude, b.longitude) }";

        $this->index("name", FieldIndexing::search());
        $this->index("terms", FieldIndexing::search());
    }
}
