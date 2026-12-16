<?php

namespace RavenDB\ServerWide;

use Symfony\Component\Serializer\Attribute\SerializedName;

class DatabaseRecordWithEtag extends DatabaseRecord
{
    #[SerializedName("Etag")]
    private ?int $etag = null;

    public function getEtag(): ?int
    {
        return $this->etag;
    }

    public function setEtag(?int $etag): void
    {
        $this->etag = $etag;
    }
}
