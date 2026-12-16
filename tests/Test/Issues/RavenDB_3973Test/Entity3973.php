<?php

namespace tests\RavenDB\Test\Issues\RavenDB_3973Test;

class Entity3973
{
    private int $organizationId = 0;
    private int $historyCode = 0;
    private int $caseId = 0;

    public function getOrganizationId(): int
    {
        return $this->organizationId;
    }

    public function setOrganizationId(int $organizationId): void
    {
        $this->organizationId = $organizationId;
    }

    public function getHistoryCode(): int
    {
        return $this->historyCode;
    }

    public function setHistoryCode(int $historyCode): void
    {
        $this->historyCode = $historyCode;
    }

    public function getCaseId(): int
    {
        return $this->caseId;
    }

    public function setCaseId(int $caseId): void
    {
        $this->caseId = $caseId;
    }
}
