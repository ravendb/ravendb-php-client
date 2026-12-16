<?php

namespace RavenDB\Documents\Operations\Attachments\Remote;

use Symfony\Component\Serializer\Attribute\SerializedName;

class ConfigureRemoteAttachmentsOperationResult
{
    #[SerializedName("RaftCommandIndex")]
    private ?int $raftCommandIndex = null;

    public function getRaftCommandIndex(): ?int
    {
        return $this->raftCommandIndex;
    }

    public function setRaftCommandIndex(?int $raftCommandIndex): void
    {
        $this->raftCommandIndex = $raftCommandIndex;
    }
}
