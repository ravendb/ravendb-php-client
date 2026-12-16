<?php

namespace RavenDB\Type;

use UnderflowException;

class Stack
{
    private array $items = [];

    public function push(mixed $value): void
    {
        $this->items[] = $value;
    }

    public function pop(): mixed
    {
        if ($this->isEmpty()) {
            throw new UnderflowException('Unexpected empty state');
        }

        return array_pop($this->items);
    }

    public function isEmpty(): bool
    {
        return empty($this->items);
    }

    public function peek(): mixed
    {
        if ($this->isEmpty()) {
            throw new UnderflowException('Unexpected empty state');
        }

        return $this->items[array_key_last($this->items)];
    }

    public function toArray(): array
    {
        return array_reverse($this->items);
    }

    public function addAll(Stack|array $stack): void
    {
        if (is_array($stack)) {
            $this->push($stack);
            return ;
        }

        foreach ($stack->toArray() as $value) {
            $this->push($value);
        }
    }
}
