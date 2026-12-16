<?php

namespace RavenDB\Documents\Indexes;

use RavenDB\Constants\DocumentsIndexingFields;
use RavenDB\Documents\DataArchival\ArchivedDataProcessingBehavior;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Exceptions\IllegalStateException;
use RavenDB\Http\ResultInterface;
use RavenDB\Type\StringArray;
use RavenDB\Type\StringSet;

use Symfony\Component\Serializer\Attribute\SerializedName;

class IndexDefinition extends IndexDefinitionBase implements ResultInterface
{
    public function __construct()
    {
        parent::__construct();

        $this->configuration = new IndexConfiguration();
    }

    #[SerializedName("LockMode")]
    private ?IndexLockMode $lockMode = null;

    #[SerializedName("AdditionalSources")]
    private ?AdditionalSourcesArray $additionalSources = null;

    #[SerializedName("AdditionalAssemblies")]
    private ?AdditionalAssemblySet $additionalAssemblies = null;

    #[SerializedName("Maps")]
    private ?StringSet $maps = null;

    #[SerializedName("Reduce")]
    private ?string $reduce = null;

    #[SerializedName("Fields")]
    private ?IndexFieldOptionsArray $fields = null;

    #[SerializedName("Configuration")]
    private ?IndexConfiguration $configuration = null;

    #[SerializedName("SourceType")]
    private ?IndexSourceType $sourceType = null;

    #[SerializedName("Type")]
    private ?IndexType $type = null;

    #[SerializedName("OutputReduceToCollection")]
    private ?string $outputReduceToCollection = null;

    #[SerializedName("ReduceOutputIndex")]
    private ?int $reduceOutputIndex = null;

    #[SerializedName("PatternForOutputReduceToCollectionReferences")]
    private ?string $patternForOutputReduceToCollectionReferences = null;

    #[SerializedName("PatternReferencesCollectionName")]
    private ?string $patternReferencesCollectionName = null;

    #[SerializedName("DeploymentMode")]
    private ?IndexDeploymentMode $deploymentMode = null;

    #[SerializedName("CompoundFields")]
    private ?array $compoundFields = null;

    #[SerializedName("SchemaDefinitions")]
    private ?IndexSchemaDefinitions $schemaDefinitions = null;

    #[SerializedName("ArchivedDataProcessingBehavior")]
    private ?ArchivedDataProcessingBehavior $archivedDataProcessingBehavior = null;

    /**
     * Index lock mode:
     * - Unlock - all index definition changes acceptable
     * - LockedIgnore - all index definition changes will be ignored, only log entry will be created
     * - LockedError - all index definition changes will raise exception
     * @return ?IndexLockMode index lock mode
     */
    public function getLockMode(): ?IndexLockMode
    {
        return $this->lockMode;
    }

    /**
     * Index lock mode:
     * - Unlock - all index definition changes acceptable
     * - LockedIgnore - all index definition changes will be ignored, only log entry will be created
     * - LockedError - all index definition changes will raise exception
     * @param ?IndexLockMode $lockMode sets the value
     */
    public function setLockMode(?IndexLockMode $lockMode): void
    {
        $this->lockMode = $lockMode;
    }

    /**
     * Additional code files to be compiled with this index.
     * @return ?AdditionalSourcesArray additional sources
     */

    public function getAdditionalSources(): ?AdditionalSourcesArray
    {
        if ($this->additionalSources == null) {
            $this->additionalSources = new AdditionalSourcesArray();
        }
        return $this->additionalSources;
    }

    /**
     * Additional code files to be compiled with this index.
     * @param AdditionalSourcesArray|array|null $additionalSources
     */
    public function setAdditionalSources(null|array|AdditionalSourcesArray $additionalSources): void
    {
        if (is_array($additionalSources)) {
            $additionalSources =  AdditionalSourcesArray::fromArray($additionalSources);
        }
        $this->additionalSources = $additionalSources;
    }

    public function getAdditionalAssemblies(): ?AdditionalAssemblySet
    {
        if ($this->additionalAssemblies == null) {
            $this->additionalAssemblies = new AdditionalAssemblySet();
        }
        return $this->additionalAssemblies;
    }

    /**
     * @param AdditionalAssemblySet|array|null $additionalAssemblies
     */
    public function setAdditionalAssemblies(AdditionalAssemblySet|array|null $additionalAssemblies): void
    {
        $this->additionalAssemblies = is_array($additionalAssemblies) ? AdditionalAssemblySet::fromArray($additionalAssemblies) : $additionalAssemblies;
    }

    /**
     * All the map functions for this index
     * @return ?StringSet index maps
     */
    public function getMaps(): ?StringSet
    {
        if ($this->maps == null) {
            $this->maps = new StringSet();
        }
        return $this->maps;
    }

    /**
     * All the map functions for this index
     * @param array|StringSet|null $maps Sets the value
     */
    public function setMaps(array|StringSet|null $maps): void
    {
        if (is_array($maps)) {
            $maps = StringSet::fromArray($maps);
        }
        $this->maps = $maps;
    }

    /**
     * Index reduce function
     * @return ?string reduce function
     */
    public function getReduce(): ?string
    {
        return $this->reduce;
    }

    /**
     * Index reduce function
     * @param ?string $reduce Sets the reduce function
     */
    public function setReduce(?string $reduce): void
    {
        $this->reduce = $reduce;
    }

    public function toString(): string
    {
        return $this->getName();
    }

    public function getFields(): ?IndexFieldOptionsArray
    {
        if ($this->fields == null) {
            $this->fields = new IndexFieldOptionsArray();
        }
        return $this->fields;
    }

    public function setFields(null|IndexFieldOptionsArray|array $fields): void
    {
        if (is_array($fields)) {
            $fields = IndexFieldOptionsArray::fromArray($fields);
        }
        $this->fields = $fields;
    }

    public function & getConfiguration(): ?IndexConfiguration
    {
        if ($this->configuration == null) {
            $this->configuration = new IndexConfiguration();
        }
        return $this->configuration;
    }

    public function setConfiguration(?IndexConfiguration $configuration): void
    {
        $this->configuration = $configuration;
    }

    public function getSourceType(): ?IndexSourceType
    {
        if ($this->sourceType == null || $this->sourceType->isNone()) {
            $this->sourceType = $this->detectStaticIndexSourceType();
        }
        return $this->sourceType;
    }

    public function setSourceType(?IndexSourceType $indexSourceType): void
    {
        $this->sourceType = $indexSourceType;
    }

    public function getType(): ?IndexType
    {
        if ($this->type == null || $this->type->isNone()) {
            $this->type = $this->detectStaticIndexType();
        }
        return $this->type;
    }

    public function setType(?IndexType $indexType): void
    {
        $this->type = $indexType;
    }

    public function detectStaticIndexSourceType(): IndexSourceType
    {
        if ($this->maps == null || $this->maps->isEmpty()) {
            throw new IllegalArgumentException("Index definition contains no Maps");
        }

        $sourceType = IndexSourceType::none();
        foreach ($this->maps as $map) {
            $mapSourceType = IndexDefinitionHelper::detectStaticIndexSourceType($map);
            if ($sourceType->isNone()) {
                $sourceType = $mapSourceType;
                continue;
            }

            if ($sourceType->getValue() != $mapSourceType->getValue()) {
                throw new IllegalStateException("Index definition cannot contain maps with different source types.");
            }
        }
        return $sourceType;
    }

    public function detectStaticIndexType(): IndexType
    {
        $firstMap = $this->maps->first();

        if ($firstMap == null) {
            throw new IllegalArgumentException("Index  definitions contains no Maps");
        }

        return IndexDefinitionHelper::detectStaticIndexType($firstMap, $this->getReduce());
    }

    /**
     * If not null than each reduce result will be created as a document in the specified collection name.
     * @return ?string true if index outputs should be saved to collection
     */
    public function getOutputReduceToCollection(): ?string {
        return $this->outputReduceToCollection;
    }

    /**
     * If not null than each reduce result will be created as a document in the specified collection name.
     * @param ?string $outputReduceToCollection Sets the value
     */
    public function setOutputReduceToCollection(?string $outputReduceToCollection): void
    {
        $this->outputReduceToCollection = $outputReduceToCollection;
    }
    /**
     * If not null then this number will be part of identifier of a created document being output of reduce function
     * @return ?int output index
     */
    public function getReduceOutputIndex(): ?int
    {
        return $this->reduceOutputIndex;
    }

    /**
     * If not null then this number will be part of identifier of a created document being output of reduce function
     * @param ?int $reduceOutputIndex output index
     */
    public function setReduceOutputIndex(?int $reduceOutputIndex): void
    {
        $this->reduceOutputIndex = $reduceOutputIndex;
    }

    /**
     * Defines pattern for identifiers of documents which reference IDs of reduce outputs documents
     * @return ?string pattern
     */
    public function getPatternForOutputReduceToCollectionReferences(): ?string
    {
        return $this->patternForOutputReduceToCollectionReferences;
    }

    /**
     * Defines pattern for identifiers of documents which reference IDs of reduce outputs documents
     * @param ?string $patternForOutputReduceToCollectionReferences pattern
     */
    public function setPatternForOutputReduceToCollectionReferences(?string $patternForOutputReduceToCollectionReferences): void
    {
        $this->patternForOutputReduceToCollectionReferences = $patternForOutputReduceToCollectionReferences;
    }

    /**
     * @return ?string Defines a collection name for reference documents created based on provided pattern
     */

    public function getPatternReferencesCollectionName(): ?string
    {
        return $this->patternReferencesCollectionName;
    }

    /**
     * @param ?string $patternReferencesCollectionName Defines a collection name for reference documents created based on provided pattern
     */
    public function setPatternReferencesCollectionName(?string $patternReferencesCollectionName): void
    {
        $this->patternReferencesCollectionName = $patternReferencesCollectionName;
    }

    public function getDeploymentMode(): ?IndexDeploymentMode
    {
        return $this->deploymentMode;
    }

    public function setDeploymentMode(?IndexDeploymentMode $deploymentMode): void
    {
        $this->deploymentMode = $deploymentMode;
    }

    /**
     * Expert: compound fields used by the Corax engine to optimize certain queries. No effect on Lucene indexes.
     * @return array|null list of field name pairs
     */
    public function getCompoundFields(): ?array
    {
        return $this->compoundFields;
    }

    public function setCompoundFields(?array $compoundFields): void
    {
        $this->compoundFields = $compoundFields;
    }

    public function getSchemaDefinitions(): ?IndexSchemaDefinitions
    {
        return $this->schemaDefinitions;
    }

    public function setSchemaDefinitions(null|IndexSchemaDefinitions|array $schemaDefinitions): void
    {
        if (is_array($schemaDefinitions)) {
            $schemaDefinitions = IndexSchemaDefinitions::fromArray($schemaDefinitions);
        }
        $this->schemaDefinitions = $schemaDefinitions;
    }

    public function getArchivedDataProcessingBehavior(): ?ArchivedDataProcessingBehavior
    {
        return $this->archivedDataProcessingBehavior;
    }

    public function setArchivedDataProcessingBehavior(?ArchivedDataProcessingBehavior $archivedDataProcessingBehavior): void
    {
        $this->archivedDataProcessingBehavior = $archivedDataProcessingBehavior;
    }

    public function compare(IndexDefinition $other): int
    {
        $result = IndexDefinitionCompareDifferences::NONE;

        if ($this === $other) {
            return $result;
        }

        $maps = array_map(self::normalize(...), $this->getMaps()->getArrayCopy());
        $otherMaps = array_map(self::normalize(...), $other->getMaps()->getArrayCopy());
        if (!self::setEquals($maps, $otherMaps, true)) {
            $result |= IndexDefinitionCompareDifferences::MAPS;
        }

        if (self::normalize($this->reduce) !== self::normalize($other->reduce)) {
            $result |= IndexDefinitionCompareDifferences::REDUCE;
        }

        $fieldsEquals = self::dictionaryEquals(
            $this->getFields()->getArrayCopy(),
            $other->getFields()->getArrayCopy(),
            fn(?IndexFieldOptions $a, ?IndexFieldOptions $b) => $a === $b || ($a !== null && $a->equals($b))
        );
        if (!$fieldsEquals) {
            $result |= IndexDefinitionCompareDifferences::FIELDS;
        }

        if (!self::dictionaryEquals($this->getConfiguration()->getArrayCopy(), $other->getConfiguration()->getArrayCopy())) {
            $result |= IndexDefinitionCompareDifferences::CONFIGURATION;
        }

        if (!self::equalsIgnoreCase($this->outputReduceToCollection, $other->outputReduceToCollection)
            || !self::equalsIgnoreCase($this->patternForOutputReduceToCollectionReferences, $other->patternForOutputReduceToCollectionReferences)
            || !self::equalsIgnoreCase($this->patternReferencesCollectionName, $other->patternReferencesCollectionName)) {
            $result |= IndexDefinitionCompareDifferences::REDUCE;
        }

        if (($this->lockMode ?? IndexLockMode::unlock()) != ($other->lockMode ?? IndexLockMode::unlock())) {
            $result |= IndexDefinitionCompareDifferences::LOCK_MODE;
        }

        if ($this->archivedDataProcessingBehavior != $other->archivedDataProcessingBehavior) {
            $result |= IndexDefinitionCompareDifferences::ARCHIVED_DATA_PROCESSING_BEHAVIOR;
        }

        if (($this->getPriority() ?? IndexPriority::normal()) != ($other->getPriority() ?? IndexPriority::normal())) {
            $result |= IndexDefinitionCompareDifferences::PRIORITY;
        }

        if (($this->getState() ?? IndexState::normal()) != ($other->getState() ?? IndexState::normal())) {
            $result |= IndexDefinitionCompareDifferences::STATE;
        }

        if ($other->deploymentMode !== null && $this->deploymentMode != $other->deploymentMode) {
            $result |= IndexDefinitionCompareDifferences::DEPLOYMENT_MODE;
        }

        $compoundFields = $this->compoundFields ?? [];
        $otherCompoundFields = $other->compoundFields ?? [];
        if (count($compoundFields) != count($otherCompoundFields)) {
            $result |= IndexDefinitionCompareDifferences::COMPOUND_FIELDS;
        } else {
            foreach ($compoundFields as $compoundField) {
                if (!in_array($compoundField, $otherCompoundFields, true)) {
                    $result |= IndexDefinitionCompareDifferences::COMPOUND_FIELDS;
                    break;
                }
            }
        }

        $schemaDefinitionsEquals = $this->schemaDefinitions === null || $other->schemaDefinitions === null
            ? $this->schemaDefinitions === $other->schemaDefinitions
            : self::dictionaryEquals($this->schemaDefinitions->getArrayCopy(), $other->schemaDefinitions->getArrayCopy());
        if (!$schemaDefinitionsEquals) {
            $result |= IndexDefinitionCompareDifferences::SCHEMA_VALIDATION_CONFIGURATION;
        }

        $additionalSources = array_map(self::normalize(...), $this->getAdditionalSources()->getArrayCopy());
        $otherAdditionalSources = array_map(self::normalize(...), $other->getAdditionalSources()->getArrayCopy());
        if (!self::dictionaryEquals($additionalSources, $otherAdditionalSources)) {
            $result |= IndexDefinitionCompareDifferences::ADDITIONAL_SOURCES;
        }

        if (!self::setEquals($this->getAdditionalAssemblies()->getArrayCopy(), $other->getAdditionalAssemblies()->getArrayCopy(), false)) {
            $result |= IndexDefinitionCompareDifferences::ADDITIONAL_ASSEMBLIES;
        }

        return $result;
    }

    public function removeDefaultValues(): void
    {
        $fields = $this->getFields();
        if ($fields->offsetExists(DocumentsIndexingFields::ALL_FIELDS)) {
            return;
        }

        foreach ($fields->getArrayCopy() as $name => $field) {
            $allDefault = true;

            if ($field !== null) {
                if ($field->getStorage() !== null) {
                    if ($field->getStorage()->isNo()) {
                        $field->setStorage(null);
                    } else {
                        $allDefault = false;
                    }
                }

                if ($field->getIndexing() !== null) {
                    if ($field->getIndexing()->isDefault()) {
                        $field->setIndexing(null);
                    } else {
                        $allDefault = false;
                    }
                }

                if (trim($field->getAnalyzer() ?? '') === '') {
                    $field->setAnalyzer(null);
                } else {
                    $allDefault = false;
                }

                if ($field->getTermVector() !== null) {
                    if ($field->getTermVector()->isNo()) {
                        $field->setTermVector(null);
                    } else {
                        $allDefault = false;
                    }
                }

                if ($field->isSuggestions() !== null) {
                    if ($field->isSuggestions() === false) {
                        $field->setSuggestions(null);
                    } else {
                        $allDefault = false;
                    }
                }

                $allDefault = $allDefault && $field->getSpatial() === null && $field->getVector() === null;
            }

            if ($allDefault) {
                $fields->offsetUnset($name);
            }
        }
    }

    public function copyTo(IndexDefinition $definition): void
    {
        $fields = null;
        if ($this->fields !== null) {
            $fields = new IndexFieldOptionsArray();
            foreach ($this->fields as $key => $value) {
                if ($value !== null) {
                    $fields[$key] = clone $value;
                }
            }
        }

        $definition->setLockMode($this->lockMode);
        $definition->setArchivedDataProcessingBehavior($this->archivedDataProcessingBehavior);
        $definition->setSchemaDefinitions($this->schemaDefinitions);
        $definition->setFields($fields);
        $definition->setName($this->getName());
        $definition->setPriority($this->getPriority());
        $definition->setReduce($this->reduce);
        $definition->setMaps(new StringSet($this->getMaps()));
        $definition->setConfiguration(new IndexConfiguration());
        $definition->setState($this->getState());
        $definition->setOutputReduceToCollection($this->outputReduceToCollection);
        $definition->setReduceOutputIndex($this->reduceOutputIndex);
        $definition->setPatternForOutputReduceToCollectionReferences($this->patternForOutputReduceToCollectionReferences);
        $definition->setPatternReferencesCollectionName($this->patternReferencesCollectionName);
        $definition->setDeploymentMode($this->deploymentMode);
        $definition->setCompoundFields($this->compoundFields);

        foreach ($this->getConfiguration() as $key => $value) {
            $definition->getConfiguration()[$key] = $value;
        }

        if ($this->additionalSources !== null) {
            foreach ($this->additionalSources as $key => $value) {
                $definition->getAdditionalSources()[$key] = $value;
            }
        }

        if ($this->additionalAssemblies !== null) {
            foreach ($this->additionalAssemblies as $additionalAssembly) {
                $copy = clone $additionalAssembly;
                if ($additionalAssembly->getUsings() !== null) {
                    $copy->setUsings(new StringSet($additionalAssembly->getUsings()));
                }
                $definition->getAdditionalAssemblies()->append($copy);
            }
        }
    }

    private static function normalize(?string $value): ?string
    {
        if ($value === null || $value === '') {
            return $value;
        }

        return preg_replace("/\r?\n/", PHP_EOL, $value);
    }

    private static function equalsIgnoreCase(?string $a, ?string $b): bool
    {
        if ($a === null || $b === null) {
            return $a === $b;
        }

        return strcasecmp($a, $b) == 0;
    }

    private static function setEquals(array $a, array $b, bool $strict): bool
    {
        if (count($a) != count($b)) {
            return false;
        }

        foreach ($a as $value) {
            if (!in_array($value, $b, $strict)) {
                return false;
            }
        }

        return true;
    }

    private static function dictionaryEquals(array $a, array $b, ?\Closure $valuesEqual = null): bool
    {
        if (count($a) != count($b)) {
            return false;
        }

        foreach ($a as $key => $value) {
            if (!array_key_exists($key, $b)) {
                return false;
            }

            $equal = $valuesEqual !== null ? $valuesEqual($value, $b[$key]) : $value === $b[$key];
            if (!$equal) {
                return false;
            }
        }

        return true;
    }
}
