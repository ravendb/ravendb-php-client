<?php

namespace RavenDB\Documents\Queries\Vector;

use RavenDB\Documents\RavenVector;

interface VectorFieldValueFactoryAccessorInterface
{
    public function getEmbeddings(): null|array|RavenVector;

    public function getText(): ?string;

    public function getById(): ?string;

    public function getTexts(): ?array;

    public function getEmbeddingsGenerationTaskIdentifier(): ?string;
}
