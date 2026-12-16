<?php

namespace RavenDB\Documents\Subscriptions;

class Revision
{
    private mixed $previous = null;
    private mixed $current = null;

    public function getPrevious(): mixed
    {
        return $this->previous;
    }

    public function setPrevious(mixed $previous): void
    {
        $this->previous = $previous;
    }

    public function getCurrent(): mixed
    {
        return $this->current;
    }

    public function setCurrent(mixed $current): void
    {
        $this->current = $current;
    }
}
