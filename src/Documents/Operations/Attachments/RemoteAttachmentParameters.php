<?php

namespace RavenDB\Documents\Operations\Attachments;

use DateTimeInterface;
use RavenDB\Documents\Attachments\RemoteAttachmentFlags;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Utils\StringUtils;
use Symfony\Component\Serializer\Attribute\SerializedName;

class RemoteAttachmentParameters
{
    #[SerializedName("At")]
    private ?DateTimeInterface $at = null;
    #[SerializedName("Identifier")]
    private ?string $identifier = null;
    #[SerializedName("Flags")]
    private ?RemoteAttachmentFlags $flags = null;

    public function __construct(?string $identifier = null, ?DateTimeInterface $at = null)
    {
        if (func_num_args() == 0) {
            return;
        }

        if (StringUtils::isBlank($identifier)) {
            throw new IllegalArgumentException("Attachment identifier cannot be null or whitespace.");
        }
        if ($at == null) {
            throw new IllegalArgumentException("Attachment upload date cannot be default value.");
        }

        $this->identifier = $identifier;
        $this->at = $at;
    }

    public function getAt(): ?DateTimeInterface
    {
        return $this->at;
    }

    public function setAt(?DateTimeInterface $at): void
    {
        $this->at = $at;
    }

    public function getIdentifier(): ?string
    {
        return $this->identifier;
    }

    public function setIdentifier(?string $identifier): void
    {
        $this->identifier = $identifier;
    }

    public function getFlags(): ?RemoteAttachmentFlags
    {
        return $this->flags;
    }

    public function setFlags(RemoteAttachmentFlags|string|int|null $flags): void
    {
        $this->flags = $flags === null || $flags instanceof RemoteAttachmentFlags ? $flags : RemoteAttachmentFlags::fromValue($flags);
    }
}
