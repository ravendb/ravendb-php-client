<?php

namespace RavenDB\Documents\Operations\TimeSeries;

use DateInterval;
use RavenDB\Type\Duration;
use RavenDB\Type\ExtendedArrayObject;
use RavenDB\Type\StringArray;

use Symfony\Component\Serializer\Attribute\SerializedName;

class TimeSeriesConfiguration
{
    public const TIME_SERIES_ROLLUP_SEPARATOR = '@';

    #[SerializedName("Collections")]
    private ?TimeSeriesCollectionConfigurationMap $collections = null;

    #[SerializedName("PolicyCheckFrequency")]
    private ?Duration $policyCheckFrequency = null;

    #[SerializedName("NamedValues")]
    private ?ExtendedArrayObject $namedValues = null;

    public function __construct(
        ?TimeSeriesCollectionConfigurationMap $collections = null,
        ?Duration                             $policyCheckFrequency = null,
        null|array                            $namedValues = null
    )
    {
        $this->collections = $collections ?? new TimeSeriesCollectionConfigurationMap();
        $this->policyCheckFrequency = $policyCheckFrequency;
        $this->namedValues = ExtendedArrayObject::ensure($namedValues);
        $this->namedValues->setKeysCaseInsensitive(true);

        $this->internalPostJsonDeserialization();
    }


    public function & getCollections(): ?TimeSeriesCollectionConfigurationMap
    {
        return $this->collections;
    }

    public function setCollections(null|TimeSeriesCollectionConfigurationMap|array $collections): void
    {
        if (is_array($collections)) {
            $collections = TimeSeriesCollectionConfigurationMap::fromArray($collections);
        }
        $this->collections = $collections;
    }

    public function getPolicyCheckFrequency(): ?Duration
    {
        return $this->policyCheckFrequency;
    }

    public function setPolicyCheckFrequency(?Duration $policyCheckFrequency): void
    {
        $this->policyCheckFrequency = $policyCheckFrequency;
    }

    public function getNamedValues(): ?array
    {
        return count($this->namedValues) ? $this->namedValues->getArrayCopy() : null;
    }

    public function setNamedValues(null|array $namedValues): void
    {
        $this->namedValues = ExtendedArrayObject::ensure($namedValues);
        $this->namedValues->setKeysCaseInsensitive(true);
    }

    public function addValueName(string $collection, string $timeSeries, array $names): void
    {
        $timeSeriesHolder = $this->namedValues[$collection] ?? [];
        $existingKey = self::findKeyIgnoreCase($timeSeriesHolder, $timeSeries);
        if ($existingKey !== null) {
            unset($timeSeriesHolder[$existingKey]);
        }
        $timeSeriesHolder[$timeSeries] = $names;
        $this->namedValues[$collection] = $timeSeriesHolder;
    }

    public function tryAddValueName(string $collection, string $timeSeries, array $names): bool
    {
        if (self::findKeyIgnoreCase($this->namedValues[$collection] ?? [], $timeSeries) !== null) {
            return false;
        }

        $this->addValueName($collection, $timeSeries, $names);
        return true;
    }

    private static function findKeyIgnoreCase(array $holder, string $key): ?string
    {
        foreach (array_keys($holder) as $existingKey) {
            if (strcasecmp($existingKey, $key) === 0) {
                return $existingKey;
            }
        }
        return null;
    }

    public function getNames(string $collection, string $timeSeries): ?array
    {
        if (empty($this->namedValues)) {
            return null;
        }

        if (!$this->namedValues->offsetExists($collection)) {
            return null;
        }
        $timeSeriesHolder = array_change_key_case($this->namedValues[$collection], CASE_LOWER);

        $timeSeriesLowerCase = strtolower($timeSeries);
        if (!array_key_exists($timeSeriesLowerCase, $timeSeriesHolder)) {
            return null;
        }
        return $timeSeriesHolder[$timeSeriesLowerCase];
    }

    private function internalPostJsonDeserialization(): void
    {
        $this->populateNamedValues();
        $this->populatePolicies();
    }

    private function populatePolicies(): void
    {
        if ($this->collections == null) {
            return;
        }

        // @todo: we should test does this work as expected
        $dic = new TimeSeriesCollectionConfigurationMap();

        foreach ($this->collections as $key => $value) {
            $dic[$key] = $value;
        }
        $this->collections = $dic;
    }

    private function populateNamedValues(): void
    {
        if (empty($this->namedValues)) {
            return;
        }

        $dic = new ExtendedArrayObject();
        $dic->setKeysCaseInsensitive(true);
        foreach ($this->namedValues as $key => $value) {
            $valueMap = [];
            $valueMap = $value;
            $dic->offsetSet($key, $valueMap);
        }

        $this->namedValues = $dic;
    }
}
