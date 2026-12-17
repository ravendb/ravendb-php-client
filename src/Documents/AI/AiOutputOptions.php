<?php

namespace RavenDB\Documents\AI;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Exceptions\IllegalArgumentException;

class AiOutputOptions
{
    private mixed $sampleObject = null;
    private ?string $outputSchema = null;
    private bool $noSchema = false;

    public static function withSampleObject(mixed $sampleObject): AiOutputOptions
    {
        if ($sampleObject === null) {
            throw new IllegalArgumentException("sampleObject cannot be null");
        }

        $options = new AiOutputOptions();
        $options->sampleObject = $sampleObject;
        return $options;
    }

    public static function withOutputSchema(?string $outputSchema): AiOutputOptions
    {
        if (trim($outputSchema ?? '') === '') {
            throw new IllegalArgumentException("outputSchema cannot be null or whitespace.");
        }

        $options = new AiOutputOptions();
        $options->outputSchema = $outputSchema;
        return $options;
    }

    public static function withNoSchema(): AiOutputOptions
    {
        $options = new AiOutputOptions();
        $options->noSchema = true;
        return $options;
    }

    public function getSampleObject(): mixed
    {
        return $this->sampleObject;
    }

    public function getOutputSchema(): ?string
    {
        return $this->outputSchema;
    }

    public function isNoSchema(): bool
    {
        return $this->noSchema;
    }

    public function setNoSchema(bool $noSchema): void
    {
        $this->noSchema = $noSchema;
    }

    public function toJson(DocumentConventions $conventions): array
    {
        $json = [];

        if ($this->sampleObject !== null) {
            $json["SampleObject"] = $conventions->getEntityMapper()->serialize($this->sampleObject, 'json');
        }

        if ($this->outputSchema !== null) {
            $json["OutputSchema"] = $this->outputSchema;
        }

        if ($this->noSchema) {
            $json["NoSchema"] = true;
        }

        return $json;
    }
}
