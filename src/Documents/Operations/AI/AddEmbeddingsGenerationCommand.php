<?php

namespace RavenDB\Documents\Operations\AI;

use RavenDB\Documents\Operations\Etl\AddEtlCommand;
use RavenDB\Exceptions\IllegalArgumentException;

class AddEmbeddingsGenerationCommand extends AddEtlCommand
{
    public function __construct(?EmbeddingsGenerationConfiguration $configuration)
    {
        if ($configuration === null) {
            throw new IllegalArgumentException("Configuration cannot be null");
        }

        parent::__construct($configuration);
        $this->resultClass = AddEmbeddingsGenerationOperationResult::class;
    }
}
