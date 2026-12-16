<?php

namespace RavenDB\Documents\Commands\Batches;

class DeletePrefixedCommandData extends DeleteCommandData
{
    public function __construct(?string $prefix)
    {
        parent::__construct($prefix);
    }

    public function serializeExtraFields(): array
    {
        return ['IdPrefixed' => true];
    }
}
