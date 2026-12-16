<?php

namespace RavenDB\Json;

use RavenDB\Constants\DocumentsMetadata;
use RavenDB\Documents\Session\MetadataDictionaryInterface;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Exceptions\NotImplementedException;
use RavenDB\Type\StringSet;

class MetadataAsDictionary implements MetadataDictionaryInterface
{
    const RESERVED_METADATA_PROPERTIES = [
        DocumentsMetadata::COLLECTION,
        DocumentsMetadata::ID,
        DocumentsMetadata::CHANGE_VECTOR,
        DocumentsMetadata::LAST_MODIFIED,
        DocumentsMetadata::RAVEN_PHP_TYPE
    ];

    private ?MetadataDictionaryInterface $parent = null;
    private ?string $parentKey = null;

    private ?array $metadata = null;
    private ?array $source = null;

    private bool $hasChanges = false;

    public function __construct(?array $metadata = null)
    {
        $this->metadata = $metadata;
        $this->source = null;
    }

    static public function fromObject(array $object, ?MetadataDictionaryInterface $parent = null, ?string $parentKey = null): MetadataAsDictionary
    {
        $instance = new self();

        $instance->source = $object;
        $instance->metadata = [];

        return $instance;
    }

    static public function fromObjectAndParent(array $object, ?MetadataDictionaryInterface $parent = null, ?string $parentKey = null): MetadataAsDictionary
    {
        $instance = self::fromObject($object);

        if ($parent == null) {
            throw new IllegalArgumentException("Parent cannot be null");
        }

        if ($parentKey == null) {
            throw new IllegalArgumentException("ParentKey cannot be null");
        }

        $instance->parent = $parent;
        $instance->parentKey = $parentKey;

        return $instance;
    }

    public function isDirty(): bool
    {
        return $this->metadata !== null && $this->hasChanges;
    }

    private function initialize(?array $metadata): void
    {
        $this->hasChanges = true;
        $this->metadata = [];
        $fields = $metadata ? array_keys($metadata) : [];
        foreach ($fields as $fieldName) {
            $this->metadata[$fieldName] = $this->convertValue($fieldName, $metadata[$fieldName]);
        }

    }

    private function markChanged(): void
    {
        $this->hasChanges = true;

        $this->parent?->put($this->parentKey, $this->toSimpleArray());
    }

    /**
     * @throws IllegalArgumentException
     */
    private function convertValue(string $key, $value)
    {
        if (is_null($value)) {
            return null;
        }

        if (is_numeric($value)) {
            return $value;
        }

        if (is_bool($value)) {
            return $value;
        }

        if (is_string($value)) {
            return $value;
        }

        if (is_object($value)) {
            $dictionary = MetadataAsDictionary::fromObjectAndParent($value, $this, $key);
            $dictionary->initialize($value);
            return $dictionary;
        }

        if (is_array($value)) {
            $result = [];

            foreach ($value as $k => $item) {
                $result[$k] = $this->convertValue($key, $item);
            }

            return $result;
        }

        throw new NotImplementedException("Implement support for numbers and more");
    }

    public function size(): int
    {
        if ($this->metadata != null) {
            return count($this->metadata);
        }

        return $this->source != null ? count($this->source) : 0;
    }

    /**
     * @param string|null $key
     * @param null|mixed $value
     */
    public function put(?string $key, $value): void
    {
        if ($this->metadata == null) {
            $this->initialize($this->source);
        }

        if (array_key_exists($key, $this->metadata)) {
            if ($this->metadata[$key] == $value) {
                return;
            }
        }

        $this->metadata[$key] = $value;
        $this->markChanged();
    }

    public function get($key)
    {
        if ($this->metadata != null) {
            if (array_key_exists($key, $this->metadata)) {
                return $this->metadata[$key];
            }
            return null;
        }

        return $this->convertValue($key, $this->source[$key]);
    }

    public static function materializeFromJson(?array $metadata): MetadataAsDictionary
    {
        $result = new MetadataAsDictionary(null);
        $result->initialize($metadata);

        return $result;
    }

    public function isEmpty(): bool
    {
        return $this->size() == 0;
    }

    public function clear(): void
    {
        if ($this->metadata === null) {
            $this->initialize($this->source);
        }

        $removed = false;
        foreach (array_keys($this->metadata) as $key) {
            if (in_array($key, self::RESERVED_METADATA_PROPERTIES, true)) {
                continue;
            }
            unset($this->metadata[$key]);
            $removed = true;
        }

        if ($removed) {
            $this->markChanged();
        }
    }

    public function containsKey($key): bool
    {
        if ($this->metadata != null) {
            return array_key_exists($key, $this->metadata);
        }

        return array_key_exists($key, $this->source);
    }

    public function count(): int
    {
        if ($this->metadata == null) {
            return 0;
        }

        return count($this->metadata);
    }

    public function toSimpleArray(): array
    {
        if ($this->metadata == null) {
            return [];
        }
        return $this->metadata;
    }

    public function remove(string $key): bool
    {
        if ($this->metadata === null) {
            $this->initialize($this->source);
        }

        if (!array_key_exists($key, $this->metadata)) {
            return false;
        }

        unset($this->metadata[$key]);
        $this->markChanged();

        return true;
    }

    public function keySet(): StringSet
    {
        if ($this->metadata == null) {
            $this->initialize($this->source);
        }

        return StringSet::fromArray(array_keys($this->metadata));
    }

    public function getString(?string $key): ?string
    {
        $obj = $this->get($key);
        return $obj != null ? strval($obj) : null;
    }

    public function getLong(string $key): int
    {
        return intval($this->get($key));
    }

    public function getBoolean(string $key): bool
    {
        $value = $this->get($key);
        return is_string($value) ? filter_var($value, FILTER_VALIDATE_BOOLEAN) : boolval($value);
    }

    public function getDouble(string $key): float
    {
        return floatval($this->get($key));
    }

    public function getObject(string $key): ?MetadataDictionaryInterface
    {
        $value = $this->get($key);
        if ($value === null || $value instanceof MetadataDictionaryInterface) {
            return $value;
        }

        return $this->wrapNested($key, $value);
    }

    /**
     * @return MetadataDictionaryInterface[]|null
     */
    public function getObjects(string $key): ?array
    {
        $values = $this->get($key);
        if ($values === null) {
            return null;
        }

        return array_map(fn($value) => $value instanceof MetadataDictionaryInterface ? $value : self::materializeFromJson($value), $values);
    }

    private function wrapNested(string $key, array $value): MetadataAsDictionary
    {
        $nested = self::fromObjectAndParent($value, $this, $key);
        $nested->metadata = $value;
        return $nested;
    }
}
