<?php

namespace RavenDB\Documents\Commands;

/**
 * @template T
 */
class StreamResult extends AbstractStreamResult
{
    /** @var T|null */
    private mixed $document = null;

    /**
     * @return T|null
     */
    public function getDocument(): mixed
    {
        return $this->document;
    }

    public function setDocument(mixed $document): void
    {
        $this->document = $document;
    }
}
