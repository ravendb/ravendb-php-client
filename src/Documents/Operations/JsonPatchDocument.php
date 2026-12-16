<?php

namespace RavenDB\Documents\Operations;

use RavenDB\Extensions\EntityMapper;

class JsonPatchDocument
{
    private array $operations = [];

    public function getOperations(): array
    {
        return $this->operations;
    }

    public function add(string $path, mixed $value): self
    {
        $this->operations[] = ['op' => 'add', 'path' => $path, 'value' => $value];
        return $this;
    }

    public function remove(string $path): self
    {
        $this->operations[] = ['op' => 'remove', 'path' => $path];
        return $this;
    }

    public function replace(string $path, mixed $value): self
    {
        $this->operations[] = ['op' => 'replace', 'path' => $path, 'value' => $value];
        return $this;
    }

    public function move(string $from, string $path): self
    {
        $this->operations[] = ['op' => 'move', 'from' => $from, 'path' => $path];
        return $this;
    }

    public function copy(string $from, string $path): self
    {
        $this->operations[] = ['op' => 'copy', 'from' => $from, 'path' => $path];
        return $this;
    }

    public function test(string $path, mixed $value): self
    {
        $this->operations[] = ['op' => 'test', 'path' => $path, 'value' => $value];
        return $this;
    }

    public function serialize(EntityMapper $entityMapper): array
    {
        return array_map(function (array $operation) use ($entityMapper) {
            if (array_key_exists('value', $operation) && (is_object($operation['value']) || is_array($operation['value']))) {
                $operation['value'] = $entityMapper->normalize($operation['value']);
            }
            return $operation;
        }, $this->operations);
    }
}
