<?php

namespace RavenDB\Documents\Commands;

/**
 * @template T
 */
class TimeSeriesStreamResult extends AbstractStreamResult
{
    /** @var T|null */
    private mixed $result = null;

    /**
     * @return T|null
     */
    public function getResult(): mixed
    {
        return $this->result;
    }

    public function setResult(mixed $result): void
    {
        $this->result = $result;
    }
}
