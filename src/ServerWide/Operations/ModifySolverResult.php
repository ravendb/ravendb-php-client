<?php

namespace RavenDB\ServerWide\Operations;

use RavenDB\Http\ResultInterface;
use RavenDB\ServerWide\ConflictSolver;
use Symfony\Component\Serializer\Attribute\SerializedName;

class ModifySolverResult implements ResultInterface
{
    #[SerializedName("Key")]
    private ?string $key = null;

    #[SerializedName("RaftCommandIndex")]
    private ?int $raftCommandIndex = null;

    #[SerializedName("Solver")]
    private ?ConflictSolver $solver = null;

    public function getKey(): ?string
    {
        return $this->key;
    }

    public function setKey(?string $key): void
    {
        $this->key = $key;
    }

    public function getRaftCommandIndex(): ?int
    {
        return $this->raftCommandIndex;
    }

    public function setRaftCommandIndex(?int $raftCommandIndex): void
    {
        $this->raftCommandIndex = $raftCommandIndex;
    }

    public function getSolver(): ?ConflictSolver
    {
        return $this->solver;
    }

    public function setSolver(?ConflictSolver $solver): void
    {
        $this->solver = $solver;
    }
}
