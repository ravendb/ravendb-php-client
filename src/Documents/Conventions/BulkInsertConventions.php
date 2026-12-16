<?php

namespace RavenDB\Documents\Conventions;

use RavenDB\Exceptions\IllegalArgumentException;

class BulkInsertConventions
{
    private DocumentConventions $conventions;
    private int $timeSeriesBatchSize = 1024;

    public function __construct(DocumentConventions $conventions)
    {
        $this->conventions = $conventions;
    }

    public function getTimeSeriesBatchSize(): int
    {
        return $this->timeSeriesBatchSize;
    }

    public function setTimeSeriesBatchSize(int $batchSize): void
    {
        $this->conventions->assertNotFrozen();

        if ($batchSize <= 0) {
            throw new IllegalArgumentException("BatchSize must be positive");
        }
        $this->timeSeriesBatchSize = $batchSize;
    }
}
