<?php

namespace RavenDB\ServerWide\Operations;

use RavenDB\ServerWide\DatabaseRecord;

interface DatabaseRecordBuilderInitializerInterface
{
    public function regular(string $databaseName): DatabaseRecordBuilderInterface;

    public function toDatabaseRecord(): DatabaseRecord;
}
