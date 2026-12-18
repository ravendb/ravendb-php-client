<?php

namespace RavenDB\Documents\Operations\CdcSink;

use RavenDB\Documents\Operations\Etl\Sql\SqlConnectionString;
use RavenDB\Exceptions\IllegalStateException;
use Symfony\Component\Serializer\Attribute\Ignore;
use Symfony\Component\Serializer\Attribute\SerializedName;

class CdcSinkConfiguration
{
    #[SerializedName("TaskId")]
    private int $taskId = 0;

    #[SerializedName("Disabled")]
    private bool $disabled = false;

    #[SerializedName("Name")]
    private ?string $name = null;

    #[SerializedName("MentorNode")]
    private ?string $mentorNode = null;

    #[SerializedName("PinToMentorNode")]
    private bool $pinToMentorNode = false;

    #[SerializedName("ConnectionStringName")]
    private ?string $connectionStringName = null;

    #[SerializedName("Tables")]
    private ?CdcSinkTableConfigList $tables = null;

    #[SerializedName("Postgres")]
    private ?CdcSinkPostgresSettings $postgres = null;

    #[SerializedName("SkipInitialLoad")]
    private bool $skipInitialLoad = false;

    public function __construct()
    {
        $this->tables = new CdcSinkTableConfigList();
    }

    private ?SqlConnectionString $connection = null;

    public function initialize(SqlConnectionString $connectionString): void
    {
        $this->connection = $connectionString;
    }

    /**
     * Connection string settings are not validated; only the configuration itself is.
     */
    public function validate(?array &$errors, bool $validateName = true, bool $validateConnection = true): bool
    {
        if ($validateConnection && $this->connection === null) {
            throw new IllegalStateException("CDC Sink configuration must be initialized");
        }

        $errors = [];

        if ($validateName && empty($this->name)) {
            $errors[] = "Name of CDC Sink configuration cannot be empty";
        }

        if (empty($this->connectionStringName)) {
            $errors[] = "ConnectionStringName cannot be empty";
        }

        if (count($this->tables ?? []) == 0) {
            $errors[] = "'Tables' list cannot be empty.";
        }

        $uniqueNames = [];
        foreach ($this->tables ?? [] as $table) {
            $name = $table->getCollectionName();

            if (self::isBlank($name)) {
                $errors[] = "Table collection name must not be empty";
            }
            if (self::isBlank($table->getSourceTableName())) {
                $errors[] = "Table '" . $name . "' must have a source table name";
            }
            if (empty($table->getPrimaryKeyColumns())) {
                $errors[] = "Table '" . $name . "' must have at least one primary key column";
            }
            if (count($table->getColumns() ?? []) == 0) {
                $errors[] = "Table '" . $name . "' must have at least one column mapping";
            }
            if (!self::addUnique($uniqueNames, $name)) {
                $errors[] = "Table name '" . $name . "' is already defined. Table names must be unique";
            }

            self::validatePrimaryKeyColumnsExist($name, $table->getPrimaryKeyColumns(), $table->getColumns(), $errors);
            self::validateColumnsAndPropertyNames($name, $table->getColumns(), $table->getEmbeddedTables(), $table->getLinkedTables(), $errors);
            self::validateEmbeddedTables($table->getEmbeddedTables(), $name, $errors);
            self::validateLinkedTables($table->getLinkedTables(), $name, $table->getColumns(), $errors);
        }

        return empty($errors);
    }

    #[Ignore]
    public function getDestination(): ?string
    {
        return $this->connection?->getConnectionString();
    }

    private static function isBlank(?string $value): bool
    {
        return $value === null || trim($value) === '';
    }

    private static function addUnique(array &$seen, ?string $value): bool
    {
        $key = strtolower($value ?? '');
        if (array_key_exists($key, $seen)) {
            return false;
        }
        $seen[$key] = true;
        return true;
    }

    private static function validatePrimaryKeyColumnsExist(?string $tableName, ?array $primaryKeyColumns, ?iterable $columns, array &$errors): void
    {
        if ($primaryKeyColumns === null || $columns === null) {
            return;
        }

        $columnNames = [];
        foreach ($columns as $column) {
            if ($column->getColumn() !== null) {
                self::addUnique($columnNames, $column->getColumn());
            }
        }

        foreach ($primaryKeyColumns as $primaryKeyColumn) {
            if (!array_key_exists(strtolower($primaryKeyColumn), $columnNames)) {
                $errors[] = "Table '" . $tableName . "': primary key column '" . $primaryKeyColumn . "' is not listed in the column mappings. " .
                    "Primary key columns must be included in the column mappings so they are stored in the document - " .
                    "without them, the system cannot identify which array element to update or delete on subsequent changes. " .
                    "Add a column mapping for this column (e.g. { Column = \"" . $primaryKeyColumn . "\", Name = \"...\" }) or correct the primary key column name.";
            }
        }
    }

    private static function validateColumnsAndPropertyNames(?string $tableName, ?iterable $columns, ?iterable $embeddedTables, ?iterable $linkedTables, array &$errors): void
    {
        if ($columns === null) {
            $errors[] = "Table '" . $tableName . "': Columns list is null";
            return;
        }

        $columnNames = [];
        $propertyNames = [];

        foreach ($columns as $column) {
            if (self::isBlank($column->getColumn())) {
                $nameHint = self::isBlank($column->getName()) ? "" : " (Name: '" . $column->getName() . "')";
                $errors[] = "Table '" . $tableName . "': column mapping has an empty Column name" . $nameHint;
                continue;
            }

            if (self::isBlank($column->getName())) {
                $errors[] = "Table '" . $tableName . "': column '" . $column->getColumn() . "' has an empty Name";
                continue;
            }

            if (!self::addUnique($columnNames, $column->getColumn())) {
                $errors[] = "Table '" . $tableName . "': duplicate column '" . $column->getColumn() . "'";
            }

            if (!self::addUnique($propertyNames, $column->getName())) {
                $errors[] = "Table '" . $tableName . "': duplicate target name '" . $column->getName() . "' (used by multiple columns)";
            }
        }

        foreach ($embeddedTables ?? [] as $embedded) {
            if ($embedded->getPropertyName() !== null && !self::addUnique($propertyNames, $embedded->getPropertyName())) {
                $errors[] = "Table '" . $tableName . "': property name '" . $embedded->getPropertyName() . "' from embedded table '" . $embedded->getSourceTableName() . "' conflicts with a column mapping or another embedded/linked table";
            }
        }

        foreach ($linkedTables ?? [] as $linked) {
            if ($linked->getPropertyName() !== null && !self::addUnique($propertyNames, $linked->getPropertyName())) {
                $errors[] = "Table '" . $tableName . "': property name '" . $linked->getPropertyName() . "' from linked table '" . $linked->getSourceTableName() . "' conflicts with a column mapping or another embedded/linked table";
            }
        }
    }

    private static function validateEmbeddedTables(?iterable $embeddedTables, ?string $parentName, array &$errors): void
    {
        $propertyNames = [];

        foreach ($embeddedTables ?? [] as $embedded) {
            $source = $embedded->getSourceTableName();
            $description = "Embedded table '" . $source . "' under '" . $parentName . "'";

            if (self::isBlank($source)) {
                $errors[] = "Embedded table under '" . $parentName . "' must have a source table name";
            } elseif (strcasecmp($source, $parentName ?? '') === 0) {
                $errors[] = $description . " cannot reference its own parent table";
            }

            if (self::isBlank($embedded->getPropertyName())) {
                $errors[] = $description . " must have a property name";
            } elseif (!self::addUnique($propertyNames, $embedded->getPropertyName())) {
                $errors[] = "Embedded table property name '" . $embedded->getPropertyName() . "' under '" . $parentName . "' is already defined. Property names must be unique within the same parent";
            }

            if (empty($embedded->getJoinColumns())) {
                $errors[] = $description . " must have join columns";
            }
            if (empty($embedded->getPrimaryKeyColumns())) {
                $errors[] = $description . " must have primary key columns";
            }
            if (count($embedded->getColumns() ?? []) == 0) {
                $errors[] = $description . " must have at least one column mapping";
            }

            self::validateJoinColumnsAreSourceColumns($description, $embedded->getJoinColumns(), $embedded->getColumns(), $errors);
            self::validatePrimaryKeyColumnsExist($source, $embedded->getPrimaryKeyColumns(), $embedded->getColumns(), $errors);
            self::validateColumnsAndPropertyNames($source, $embedded->getColumns(), $embedded->getEmbeddedTables(), $embedded->getLinkedTables(), $errors);
            self::validateEmbeddedTables($embedded->getEmbeddedTables(), $source, $errors);
            self::validateLinkedTables($embedded->getLinkedTables(), $source, $embedded->getColumns(), $errors);
        }
    }

    private static function validateLinkedTables(?iterable $linkedTables, ?string $parentName, ?iterable $parentColumns, array &$errors): void
    {
        $propertyNames = [];

        foreach ($linkedTables ?? [] as $linked) {
            $description = "Linked table '" . $linked->getSourceTableName() . "' under '" . $parentName . "'";

            if (self::isBlank($linked->getSourceTableName())) {
                $errors[] = "Linked table under '" . $parentName . "' must have a source table name";
            }

            if (self::isBlank($linked->getPropertyName())) {
                $errors[] = $description . " must have a property name";
            } elseif (!self::addUnique($propertyNames, $linked->getPropertyName())) {
                $errors[] = "Linked table property name '" . $linked->getPropertyName() . "' under '" . $parentName . "' is already defined. Property names must be unique within the same parent";
            }

            if (self::isBlank($linked->getLinkedCollectionName())) {
                $errors[] = $description . " must have a linked collection name";
            }
            if (empty($linked->getJoinColumns())) {
                $errors[] = $description . " must have join columns";
            }

            self::validateJoinColumnsAreSourceColumns($description, $linked->getJoinColumns(), $parentColumns, $errors);
        }
    }

    private static function validateJoinColumnsAreSourceColumns(string $description, ?array $joinColumns, ?iterable $columns, array &$errors): void
    {
        if ($joinColumns === null || $columns === null) {
            return;
        }

        foreach ($joinColumns as $joinColumn) {
            if (self::isBlank($joinColumn)) {
                $errors[] = $description . ": join column names cannot be empty";
                continue;
            }

            $renamedFrom = null;
            foreach ($columns as $column) {
                if (strcasecmp($column->getColumn() ?? '', $joinColumn) === 0) {
                    $renamedFrom = null;
                    break;
                }
                if ($renamedFrom === null && strcasecmp($column->getName() ?? '', $joinColumn) === 0) {
                    $renamedFrom = $column->getColumn();
                }
            }

            if ($renamedFrom !== null) {
                $errors[] = $description . ": join column '" . $joinColumn . "' is a mapped property name, not a source column. " .
                    "Join columns must name source columns - use '" . $renamedFrom . "' instead.";
            }
        }
    }

    #[Ignore]
    public function getTaskKey(): int
    {
        return $this->taskId;
    }

    #[Ignore]
    public function getDefaultTaskName(): string
    {
        return "CDC Sink to " . $this->connectionStringName;
    }

    #[Ignore]
    public function getTaskName(): ?string
    {
        return $this->name;
    }

    #[Ignore]
    public function isResourceIntensive(): bool
    {
        return false;
    }

    #[Ignore]
    public function isPinnedToMentorNode(): bool
    {
        return $this->pinToMentorNode;
    }

    /**
     * @return TableInfo[]
     */
    public function collectAllTablesFlat(string $defaultSchema): array
    {
        $tables = [];
        $addUnique = function (?string $schema, ?string $tableName) use (&$tables, $defaultSchema): void {
            $info = new TableInfo();
            $info->setSchema(empty($schema) ? $defaultSchema : $schema);
            $info->setTableName($tableName);

            foreach ($tables as $existing) {
                if ($existing->equals($info)) {
                    return;
                }
            }

            $tables[] = $info;
        };

        foreach ($this->tables ?? [] as $table) {
            if ($table->isDisabled()) {
                continue;
            }

            $addUnique($table->getSourceTableSchema(), $table->getSourceTableName());
            self::forEachEmbeddedTable(
                $table->getEmbeddedTables(),
                fn(CdcSinkEmbeddedTableConfig $embedded) => $addUnique($embedded->getSourceTableSchema(), $embedded->getSourceTableName())
            );
        }

        return $tables;
    }

    public static function forEachEmbeddedTable(?iterable $embeddedTables, callable $action): void
    {
        foreach ($embeddedTables ?? [] as $embedded) {
            $action($embedded);
            self::forEachEmbeddedTable($embedded->getEmbeddedTables(), $action);
        }
    }

    public function getTaskId(): int
    {
        return $this->taskId;
    }

    public function setTaskId(int $taskId): void
    {
        $this->taskId = $taskId;
    }

    public function isDisabled(): bool
    {
        return $this->disabled;
    }

    public function setDisabled(bool $disabled): void
    {
        $this->disabled = $disabled;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getMentorNode(): ?string
    {
        return $this->mentorNode;
    }

    public function setMentorNode(?string $mentorNode): void
    {
        $this->mentorNode = $mentorNode;
    }

    public function isPinToMentorNode(): bool
    {
        return $this->pinToMentorNode;
    }

    public function setPinToMentorNode(bool $pinToMentorNode): void
    {
        $this->pinToMentorNode = $pinToMentorNode;
    }

    public function getConnectionStringName(): ?string
    {
        return $this->connectionStringName;
    }

    public function setConnectionStringName(?string $connectionStringName): void
    {
        $this->connectionStringName = $connectionStringName;
    }

    public function getTables(): ?CdcSinkTableConfigList
    {
        return $this->tables;
    }

    public function setTables(null|CdcSinkTableConfigList|array $tables): void
    {
        $this->tables = is_array($tables) ? CdcSinkTableConfigList::fromArray($tables) : $tables;
    }

    public function getPostgres(): ?CdcSinkPostgresSettings
    {
        return $this->postgres;
    }

    public function setPostgres(?CdcSinkPostgresSettings $postgres): void
    {
        $this->postgres = $postgres;
    }

    public function isSkipInitialLoad(): bool
    {
        return $this->skipInitialLoad;
    }

    public function setSkipInitialLoad(bool $skipInitialLoad): void
    {
        $this->skipInitialLoad = $skipInitialLoad;
    }
}
