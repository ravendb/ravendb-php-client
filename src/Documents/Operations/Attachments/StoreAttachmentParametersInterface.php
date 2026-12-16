<?php

namespace RavenDB\Documents\Operations\Attachments;

interface StoreAttachmentParametersInterface
{
    public function getName(): ?string;

    public function getStream(): mixed;

    public function getChangeVector(): ?string;

    public function setChangeVector(?string $changeVector): void;

    public function getContentType(): ?string;

    public function setContentType(?string $contentType): void;

    public function getRemoteParameters(): ?RemoteAttachmentParameters;

    public function setRemoteParameters(?RemoteAttachmentParameters $remoteParameters): void;
}
