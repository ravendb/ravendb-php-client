<?php

namespace RavenDB\Documents;

class StartingPointChangeVector
{
    private string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function from(string $changeVector): StartingPointChangeVector
    {
        return new StartingPointChangeVector($changeVector);
    }

    public static function doNotChange(): StartingPointChangeVector
    {
        return new StartingPointChangeVector("DoNotChange");
    }

    public static function lastDocument(): StartingPointChangeVector
    {
        return new StartingPointChangeVector("LastDocument");
    }

    public static function beginningOfTime(): StartingPointChangeVector
    {
        return new StartingPointChangeVector("BeginningOfTime");
    }

    public function getValue(): string
    {
        return $this->value;
    }
}
