<?php

namespace tests\RavenDB\Test\Querying\Core\Entities;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class CameraCost extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from camera in docs.Cameras select new { camera.manufacturer, camera.cost, camera.megapixels }";
    }
}
