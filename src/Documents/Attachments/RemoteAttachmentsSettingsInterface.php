<?php

namespace RavenDB\Documents\Attachments;

interface RemoteAttachmentsSettingsInterface
{
    public function getRemoteFolderName(): ?string;

    public function setRemoteFolderName(?string $remoteFolderName): void;
}
