<?php

namespace RavenDB\Documents\Operations\Attachments;

use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Utils\StringUtils;

class StoreAttachmentParameters implements StoreAttachmentParametersInterface
{
    private string $name;
    private mixed $stream;
    private ?string $changeVector = null;
    private ?string $contentType = null;
    private ?RemoteAttachmentParameters $remoteParameters = null;

    public function __construct(?string $name, mixed $stream)
    {
        if (StringUtils::isBlank($name)) {
            throw new IllegalArgumentException("Attachment name cannot be null or whitespace.");
        }
        if ($stream === null) {
            throw new IllegalArgumentException("Attachment stream cannot be null.");
        }

        $this->name = $name;
        $this->stream = $stream;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function getStream(): mixed
    {
        return $this->stream;
    }

    public function getChangeVector(): ?string
    {
        return $this->changeVector;
    }

    public function setChangeVector(?string $changeVector): void
    {
        $this->changeVector = $changeVector;
    }

    public function getContentType(): ?string
    {
        return $this->contentType;
    }

    public function setContentType(?string $contentType): void
    {
        $this->contentType = $contentType;
    }

    public function getRemoteParameters(): ?RemoteAttachmentParameters
    {
        return $this->remoteParameters;
    }

    public function setRemoteParameters(?RemoteAttachmentParameters $remoteParameters): void
    {
        $this->remoteParameters = $remoteParameters;
    }
}
