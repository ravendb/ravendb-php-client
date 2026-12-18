<?php

namespace RavenDB\Documents\Operations\CdcSink\Schema;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\Operations\Etl\Sql\SqlConnectionString;
use RavenDB\Documents\Operations\MaintenanceOperationInterface;
use RavenDB\Http\RavenCommand;

class GetCdcSinkSchemaOperation implements MaintenanceOperationInterface
{
    private CdcSinkSchemaRequest $request;

    public function __construct(CdcSinkSchemaRequest|SqlConnectionString|string $source, ?array $schemas = null)
    {
        if ($source instanceof CdcSinkSchemaRequest) {
            $this->request = $source;
            return;
        }

        $this->request = new CdcSinkSchemaRequest();
        $this->request->setSchemas($schemas);

        if ($source instanceof SqlConnectionString) {
            $this->request->setConnection($source);
        } else {
            $this->request->setConnectionStringName($source);
        }
    }

    public function getCommand(DocumentConventions $conventions): RavenCommand
    {
        return new GetCdcSinkSchemaCommand($this->request);
    }
}
