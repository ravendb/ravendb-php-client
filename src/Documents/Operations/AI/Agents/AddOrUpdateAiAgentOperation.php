<?php

namespace RavenDB\Documents\Operations\AI\Agents;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\Operations\MaintenanceOperationInterface;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Http\RavenCommand;

class AddOrUpdateAiAgentOperation implements MaintenanceOperationInterface
{
    private AiAgentConfiguration $configuration;
    private mixed $sampleObject;

    public function __construct(?AiAgentConfiguration $configuration, mixed $sampleObject = null)
    {
        if ($configuration === null) {
            throw new IllegalArgumentException("configuration cannot be null");
        }

        $this->configuration = $configuration;
        $this->sampleObject = $sampleObject;
    }

    public function getCommand(DocumentConventions $conventions): RavenCommand
    {
        if ($this->sampleObject !== null && self::hasNoSampleObjectOrSchema($this->configuration)) {
            $this->configuration->setSampleObject($conventions->getEntityMapper()->serialize($this->sampleObject, 'json'));
        }

        return new AddOrUpdateAiAgentOperationCommand($this->configuration);
    }

    public static function hasNoSampleObjectOrSchema(AiAgentConfiguration $configuration): bool
    {
        return trim($configuration->getOutputSchema() ?? '') === '' && trim($configuration->getSampleObject() ?? '') === '';
    }
}
