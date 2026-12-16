<?php

namespace RavenDB\Documents\Smuggler;

class DatabaseSmugglerImportOptions extends DatabaseSmugglerOptions
{
    private bool $skipRevisionCreation = false;

    public function __construct(?DatabaseSmugglerOptions $options = null)
    {
        parent::__construct();

        if ($options === null) {
            return;
        }

        $this->setIncludeExpired($options->isIncludeExpired());
        $this->setIncludeArtificial($options->isIncludeArtificial());
        $this->setIncludeArchived($options->isIncludeArchived());
        $this->setMaxStepsForTransformScript($options->getMaxStepsForTransformScript());
        $this->setOperateOnTypes($options->getOperateOnTypes()->getArrayCopy());
        $this->setRemoveAnalyzers($options->isRemoveAnalyzers());
        $this->setTransformScript($options->getTransformScript());
    }

    public function isSkipRevisionCreation(): bool
    {
        return $this->skipRevisionCreation;
    }

    public function setSkipRevisionCreation(bool $skipRevisionCreation): void
    {
        $this->skipRevisionCreation = $skipRevisionCreation;
    }

    public function toRequestBody(): array
    {
        $body = parent::toRequestBody();
        $body['SkipRevisionCreation'] = $this->skipRevisionCreation;
        return $body;
    }
}
