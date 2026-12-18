<?php

namespace RavenDB\Documents\Changes;

class IndexRenameChange extends IndexChange
{
    private ?string $oldIndexName = null;

    public function getOldIndexName(): ?string
    {
        return $this->oldIndexName;
    }

    public function setOldIndexName(?string $oldIndexName): void
    {
        $this->oldIndexName = $oldIndexName;
    }
}
