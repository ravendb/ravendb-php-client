<?php

namespace RavenDB\Documents\Operations\Etl;

use RavenDB\Type\StringList;
use Symfony\Component\Serializer\Attribute\Ignore;
use Symfony\Component\Serializer\Attribute\SerializedName;

class Transformation
{
    #[SerializedName("Name")]
    private ?string $name = null;

    #[SerializedName("Disabled")]
    private bool $disabled = false;

    #[SerializedName("Collections")]
    private ?StringList $collections = null;

    #[SerializedName("ApplyToAllDocuments")]
    private bool $applyToAllDocuments = false;

    #[SerializedName("Script")]
    private ?string $script = null;

    #[SerializedName("DocumentIdPostfix")]
    private ?string $documentIdPostfix = null;

    public function __construct()
    {
        $this->collections = new StringList();
    }

    #[Ignore]
    public function getCollectionsFromScript(): ?array
    {
        $script = $this->script ?? "";
        preg_match_all('/loadTo(\w+)/', $script, $match);
        preg_match_all("/loadTo\\('([\\w.]*)'|loadTo\\(\"([\\w.]*)\"/", $script, $matchAlt, PREG_SET_ORDER);

        if (empty($match[1]) && empty($matchAlt)) {
            return null;
        }

        $collections = $match[1];
        foreach ($matchAlt as $alt) {
            $collections[] = ($alt[1] ?? '') !== '' ? $alt[1] : ($alt[2] ?? '');
        }

        return $collections;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function isDisabled(): bool
    {
        return $this->disabled;
    }

    public function setDisabled(bool $disabled): void
    {
        $this->disabled = $disabled;
    }

    public function getCollections(): ?StringList
    {
        return $this->collections;
    }

    public function setCollections(null|StringList|array $collections): void
    {
        $this->collections = is_array($collections) ? StringList::fromArray($collections) : $collections;
    }

    public function isApplyToAllDocuments(): bool
    {
        return $this->applyToAllDocuments;
    }

    public function setApplyToAllDocuments(bool $applyToAllDocuments): void
    {
        $this->applyToAllDocuments = $applyToAllDocuments;
    }

    public function getScript(): ?string
    {
        return $this->script;
    }

    public function setScript(?string $script): void
    {
        $this->script = $script;
    }

    public function getDocumentIdPostfix(): ?string
    {
        return $this->documentIdPostfix;
    }

    public function setDocumentIdPostfix(?string $documentIdPostfix): void
    {
        $this->documentIdPostfix = $documentIdPostfix;
    }
}
