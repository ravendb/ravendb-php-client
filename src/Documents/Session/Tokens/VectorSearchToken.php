<?php

namespace RavenDB\Documents\Session\Tokens;

use RavenDB\Documents\Indexes\Vector\VectorEmbeddingType;
use RavenDB\Exceptions\IllegalStateException;
use RavenDB\Utils\StringBuilder;

class VectorSearchToken extends WhereToken
{
    private const AI_TASK_METHOD_NAME = "ai.task";
    private const EMBEDDING_PREFIX = "embedding.";
    private const EMBEDDING_FOR_DOCUMENT = self::EMBEDDING_PREFIX . "forDoc";
    private const EMBEDDING_TEXT = self::EMBEDDING_PREFIX . "text";
    private const EMBEDDING_TEXT_INT8 = self::EMBEDDING_PREFIX . "text_i8";
    private const EMBEDDING_TEXT_INT1 = self::EMBEDDING_PREFIX . "text_i1";
    private const EMBEDDING_SINGLE_INT8 = self::EMBEDDING_PREFIX . "f32_i8";
    private const EMBEDDING_SINGLE_INT1 = self::EMBEDDING_PREFIX . "f32_i1";
    private const EMBEDDING_INT8 = self::EMBEDDING_PREFIX . "i8";
    private const EMBEDDING_INT1 = self::EMBEDDING_PREFIX . "i1";

    private VectorEmbeddingType $sourceQuantizationType;
    private VectorEmbeddingType $targetQuantizationType;
    private ?float $similarityThreshold;
    private ?int $numberOfCandidatesForQuerying;
    private bool $isDocumentId;
    private ?string $embeddingsGenerationTaskIdentifier;
    private ?string $embeddingsGenerationTaskIdentifierByValue;

    public function __construct(
        string $fieldName,
        string $parameterName,
        VectorEmbeddingType $sourceQuantizationType,
        VectorEmbeddingType $targetQuantizationType,
        ?float $similarityThreshold,
        ?int $numberOfCandidatesForQuerying,
        bool $isExact,
        bool $isDocumentId,
        ?string $embeddingsGenerationTaskIdentifier,
        ?string $embeddingsGenerationTaskIdentifierByValue = null
    ) {
        if ($embeddingsGenerationTaskIdentifier !== null && $embeddingsGenerationTaskIdentifierByValue !== null) {
            throw new IllegalStateException("Embeddings generation task identifier set in value factory cannot be used with field factory. It solely purpose to use already generated embeddings.");
        }

        parent::__construct();
        $this->setFieldName($fieldName);
        $this->setParameterName($parameterName);
        $this->setWhereOperator(WhereOperator::vectorSearch());
        $this->setOptions(new WhereOptions($isExact));

        $this->sourceQuantizationType = $sourceQuantizationType;
        $this->targetQuantizationType = $targetQuantizationType;
        $this->similarityThreshold = $similarityThreshold;
        $this->numberOfCandidatesForQuerying = $numberOfCandidatesForQuerying;
        $this->isDocumentId = $isDocumentId;
        $this->embeddingsGenerationTaskIdentifier = $embeddingsGenerationTaskIdentifier;
        $this->embeddingsGenerationTaskIdentifierByValue = $embeddingsGenerationTaskIdentifierByValue;
    }

    public function addAlias(string $alias): WhereToken
    {
        if ($this->getFieldName() == "id()") {
            return $this;
        }

        $token = new VectorSearchToken(
            $alias . "." . $this->getFieldName(),
            $this->getParameterName(),
            $this->sourceQuantizationType,
            $this->targetQuantizationType,
            $this->similarityThreshold,
            $this->numberOfCandidatesForQuerying,
            $this->getOptions()->isExact(),
            $this->isDocumentId,
            $this->embeddingsGenerationTaskIdentifier,
            $this->embeddingsGenerationTaskIdentifierByValue
        );
        $token->setOptions($this->getOptions());

        return $token;
    }

    public function writeTo(StringBuilder &$writer): void
    {
        $options = $this->getOptions();

        if ($options->getBoost() !== null) {
            $writer->append("boost(");
        }

        if ($options->isExact()) {
            $writer->append("exact(");
        }

        $writer->append("vector.search(");

        if ($this->sourceQuantizationType->isSingle() && $this->targetQuantizationType->isSingle()) {
            $writer->append($this->getFieldName());
        } else {
            $methodName = self::configurationToMethodName($this->sourceQuantizationType, $this->targetQuantizationType);

            if ($this->sourceQuantizationType->isText() && $this->embeddingsGenerationTaskIdentifier !== null) {
                $writer->append($methodName . "(" . $this->getFieldName() . "," . self::AI_TASK_METHOD_NAME . "('" . $this->embeddingsGenerationTaskIdentifier . "'))");
            } else {
                $writer->append($methodName . "(" . $this->getFieldName() . ")");
            }
        }

        $writer->append(", ");

        if ($this->isDocumentId) {
            $writer->append(self::EMBEDDING_FOR_DOCUMENT . "($" . $this->getParameterName() . ")");
        } elseif ($this->embeddingsGenerationTaskIdentifierByValue !== null) {
            $writer->append(self::EMBEDDING_TEXT . "($" . $this->getParameterName() . ", " . self::AI_TASK_METHOD_NAME . "('" . $this->embeddingsGenerationTaskIdentifierByValue . "'))");
        } else {
            $writer->append("$" . $this->getParameterName());
        }

        if ($this->similarityThreshold !== null || $this->numberOfCandidatesForQuerying !== null) {
            $writer->append(", " . ($this->similarityThreshold ?? "null"));
            $writer->append(", " . ($this->numberOfCandidatesForQuerying ?? "null"));
        }

        $writer->append(")");

        if ($options->isExact()) {
            $writer->append(")");
        }

        if ($options->getBoost() !== null) {
            $writer->append(", " . $options->getBoost() . ")");
        }
    }

    private static function configurationToMethodName(VectorEmbeddingType $source, VectorEmbeddingType $destination): string
    {
        return match ($source->getValue() . "->" . $destination->getValue()) {
            "Single->Int8" => self::EMBEDDING_SINGLE_INT8,
            "Single->Binary" => self::EMBEDDING_SINGLE_INT1,
            "Text->Single" => self::EMBEDDING_TEXT,
            "Text->Int8" => self::EMBEDDING_TEXT_INT8,
            "Text->Binary" => self::EMBEDDING_TEXT_INT1,
            "Int8->Int8" => self::EMBEDDING_INT8,
            "Binary->Binary" => self::EMBEDDING_INT1,
            default => throw new IllegalStateException("Invalid embedding configuration. SourceEmbedding: " . $source . ", DestinationEmbedding: " . $destination),
        };
    }
}
