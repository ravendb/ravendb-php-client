<?php

namespace RavenDB\Documents\Smuggler;

use Symfony\Component\Serializer\Attribute\SerializedName;

class CountsWithLastEtagAndAttachments extends CountsWithLastEtag
{
    #[SerializedName('Attachments')]
    private ?Counts $attachments = null;

    public function getAttachments(): ?Counts
    {
        return $this->attachments;
    }

    public function setAttachments(?Counts $attachments): void
    {
        $this->attachments = $attachments;
    }
}
