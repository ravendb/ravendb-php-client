<?php

namespace RavenDB\Documents\Session;

use RavenDB\Type\TypedArrayInterface;

interface MetadataDictionaryInterface extends TypedArrayInterface
{
    public function isDirty(): bool;

    /**
     * @param string|null $key
     * @param null|mixed $value
     * @return mixed
     */
    public function put(?string $key, $value);


    public function get(?string $key);

    public function containsKey($key): bool;
    public function count(): int;
    public function toSimpleArray(): array;

    public function remove(string $key): bool;
    public function clear(): void;

    public function getString(?string $key): ?string;
    public function getLong(string $key): int;
    public function getBoolean(string $key): bool;
    public function getDouble(string $key): float;
    public function getObject(string $key): ?MetadataDictionaryInterface;

    /**
     * @return MetadataDictionaryInterface[]|null
     */
    public function getObjects(string $key): ?array;
}
