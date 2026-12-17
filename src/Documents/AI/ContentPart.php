<?php

namespace RavenDB\Documents\AI;

abstract class ContentPart
{
    private string $type;

    protected function __construct(string $type)
    {
        $this->type = $type;
    }

    public function getType(): string
    {
        return $this->type;
    }

    abstract public function toJson(): array;
}
