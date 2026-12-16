<?php

namespace RavenDB\Documents\Replication;

use Symfony\Component\Serializer\Attribute\SerializedName;

abstract class ReplicationNode
{
    #[SerializedName("Url")]
    private ?string $url = null;

    #[SerializedName("Database")]
    private ?string $database = null;

    #[SerializedName("Disabled")]
    private bool $disabled = false;

    abstract public function getReplicationType(): ReplicationType;

    public function getUrl(): ?string
    {
        return $this->url;
    }

    public function setUrl(?string $url): void
    {
        $this->url = $url === null ? null : rtrim($url, '/');
    }

    public function getDatabase(): ?string
    {
        return $this->database;
    }

    public function setDatabase(?string $database): void
    {
        $this->database = $database;
    }

    public function isDisabled(): bool
    {
        return $this->disabled;
    }

    public function setDisabled(bool $disabled): void
    {
        $this->disabled = $disabled;
    }

    public function getType(): ReplicationType
    {
        return $this->getReplicationType();
    }

    public function isEqualTo(ReplicationNode $other): bool
    {
        return self::equalsIgnoreCase($this->database, $other->database);
    }

    protected static function equalsIgnoreCase(?string $left, ?string $right): bool
    {
        if ($left === null || $right === null) {
            return $left === $right;
        }

        return strcasecmp($left, $right) == 0;
    }

    public function equals(?object $other): bool
    {
        if ($other === null) {
            return false;
        }

        if ($other === $this) {
            return true;
        }

        return get_class($other) == get_class($this) && $this->isEqualTo($other);
    }

    public function toJson(): array
    {
        return [
            'Database' => $this->database,
            'Url' => $this->url,
            'Disabled' => $this->disabled,
            'Type' => $this->getType()->getValue(),
        ];
    }

    public function __toString(): string
    {
        $str = $this->fromString();
        if ($this->disabled) {
            $str .= " - DISABLED";
        }

        return $str;
    }

    public function fromString(): string
    {
        return "[" . $this->database . " @ " . $this->url . "]";
    }
}
