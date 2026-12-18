<?php

namespace RavenDB\Documents\Indexes;

use Symfony\Component\Serializer\Attribute\SerializedName;

class TreesReduceDetails
{
    #[SerializedName("NumberOfModifiedLeafs")]
    private ?int $numberOfModifiedLeafs = null;

    #[SerializedName("NumberOfModifiedBranches")]
    private ?int $numberOfModifiedBranches = null;

    #[SerializedName("NumberOfCompressedLeafs")]
    private ?int $numberOfCompressedLeafs = null;

    public function getNumberOfModifiedLeafs(): ?int
    {
        return $this->numberOfModifiedLeafs;
    }

    public function setNumberOfModifiedLeafs(?int $numberOfModifiedLeafs): void
    {
        $this->numberOfModifiedLeafs = $numberOfModifiedLeafs;
    }

    public function getNumberOfModifiedBranches(): ?int
    {
        return $this->numberOfModifiedBranches;
    }

    public function setNumberOfModifiedBranches(?int $numberOfModifiedBranches): void
    {
        $this->numberOfModifiedBranches = $numberOfModifiedBranches;
    }

    public function getNumberOfCompressedLeafs(): ?int
    {
        return $this->numberOfCompressedLeafs;
    }

    public function setNumberOfCompressedLeafs(?int $numberOfCompressedLeafs): void
    {
        $this->numberOfCompressedLeafs = $numberOfCompressedLeafs;
    }
}
