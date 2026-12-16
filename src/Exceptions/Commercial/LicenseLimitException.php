<?php

namespace RavenDB\Exceptions\Commercial;

use RavenDB\Exceptions\RavenException;

class LicenseLimitException extends RavenException
{
    private ?LimitType $limitType = null;

    public function getLimitType(): ?LimitType
    {
        return $this->limitType;
    }

    public function setLimitType(?LimitType $limitType): void
    {
        $this->limitType = $limitType;
    }
}
