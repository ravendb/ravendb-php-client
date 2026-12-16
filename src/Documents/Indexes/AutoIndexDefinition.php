<?php

namespace RavenDB\Documents\Indexes;

use Symfony\Component\Serializer\Attribute\SerializedName;

class AutoIndexDefinition extends IndexDefinitionBase
{
    #[SerializedName("Type")]
    private ?IndexType $type = null;

    #[SerializedName("Collection")]
    private ?string $collection = null;
    #[SerializedName("MapFields")]
    private ?AutoIndexFieldOptionsMap $mapFields = null;
    #[SerializedName("GroupByFields")]
    private ?AutoIndexFieldOptionsMap $groupByFields = null;
    #[SerializedName("GroupByFieldNames")]
    private ?array $groupByFieldNames = null;

    public function __construct()
    {
        parent::__construct();
    }

    public function getType(): ?IndexType
    {
        return $this->type;
    }

    public function setType(?IndexType $type): void
    {
        $this->type = $type;
    }

    public function getCollection(): ?string
    {
        return $this->collection;
    }

    public function setCollection(?string $collection): void
    {
        $this->collection = $collection;
    }

    public function getMapFields(): ?AutoIndexFieldOptionsMap
    {
        return $this->mapFields;
    }

    public function setMapFields(?AutoIndexFieldOptionsMap $mapFields): void
    {
        $this->mapFields = $mapFields;
    }

    public function getGroupByFields(): ?AutoIndexFieldOptionsMap
    {
        return $this->groupByFields;
    }

    public function setGroupByFields(?AutoIndexFieldOptionsMap $groupByFields): void
    {
        $this->groupByFields = $groupByFields;
    }

    public function getGroupByFieldNames(): ?array
    {
        return $this->groupByFieldNames;
    }

    public function setGroupByFieldNames(?array $groupByFieldNames): void
    {
        $this->groupByFieldNames = $groupByFieldNames;
    }

    public function compare(?AutoIndexDefinition $other): int
    {
        if ($other === null) {
            return IndexDefinitionCompareDifferences::ALL;
        }

        if ($this === $other) {
            return IndexDefinitionCompareDifferences::NONE;
        }

        $result = IndexDefinitionCompareDifferences::NONE;

        if ($this->collection !== $other->collection || !self::fieldsEqual($this->mapFields, $other->mapFields)) {
            $result |= IndexDefinitionCompareDifferences::MAPS;
        }

        if (!self::fieldsEqual($this->groupByFields, $other->groupByFields)) {
            $result |= IndexDefinitionCompareDifferences::REDUCE;
        }

        if ($this->getPriority() != $other->getPriority()) {
            $result |= IndexDefinitionCompareDifferences::PRIORITY;
        }

        if ($this->getState() != $other->getState()) {
            $result |= IndexDefinitionCompareDifferences::STATE;
        }

        return $result;
    }

    private static function fieldsEqual(?AutoIndexFieldOptionsMap $a, ?AutoIndexFieldOptionsMap $b): bool
    {
        if ($a === null || $b === null) {
            return $a === $b;
        }

        return $a->getArrayCopy() == $b->getArrayCopy();
    }
}
