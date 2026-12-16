<?php

namespace RavenDB\Documents\Smuggler;

use RavenDB\Documents\Commands\GetNextOperationIdCommand;
use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Operations\Operation;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Exceptions\IllegalStateException;
use RavenDB\Http\RequestExecutor;

class DatabaseSmuggler
{
    private DocumentStoreInterface $store;
    private ?string $databaseName;
    private ?RequestExecutor $requestExecutor = null;

    public function __construct(DocumentStoreInterface $store, ?string $databaseName = null)
    {
        $this->store = $store;
        $this->databaseName = $databaseName ?? $store->getDatabase();
    }

    public function forDatabase(string $databaseName): DatabaseSmuggler
    {
        if ($this->databaseName !== null && strcasecmp($databaseName, $this->databaseName) === 0) {
            return $this;
        }

        return new DatabaseSmuggler($this->store, $databaseName);
    }

    /**
     * Exports the database to a file path, an open writable stream, or another database through its smuggler.
     * Exporting to another database returns the import operation.
     *
     * @param string|resource|DatabaseSmuggler $to
     */
    public function export(DatabaseSmugglerExportOptions $options, mixed $to): Operation
    {
        if ($to instanceof DatabaseSmuggler) {
            return $this->exportToDatabase($options, $to);
        }

        if (is_resource($to)) {
            return $this->exportWith($options, function (string $dump) use ($to) {
                if (fwrite($to, $dump) === false) {
                    throw new IllegalStateException('Could not export to provided stream.');
                }
            });
        }

        if (!is_string($to)) {
            throw new IllegalArgumentException('Export target must be a file path, a stream resource or a DatabaseSmuggler.');
        }

        return $this->exportWith($options, function (string $dump) use ($to) {
            $directory = dirname($to);
            if (!is_dir($directory) && !@mkdir($directory, 0777, true) && !is_dir($directory)) {
                throw new IllegalStateException("Cannot export to selected path $to, please ensure you selected proper filename.");
            }

            if (@file_put_contents($to, $dump) === false) {
                throw new IllegalStateException("Could not save export file $to.");
            }
        });
    }

    private function exportToDatabase(DatabaseSmugglerExportOptions $options, DatabaseSmuggler $toDatabase): Operation
    {
        $stream = fopen('php://temp', 'w+b');
        try {
            $this->export($options, $stream);
            return $toDatabase->import(new DatabaseSmugglerImportOptions($options), $stream);
        } finally {
            fclose($stream);
        }
    }

    private function exportWith(DatabaseSmugglerExportOptions $options, \Closure $handleResponse): Operation
    {
        $requestExecutor = $this->getRequestExecutor();

        $getOperationIdCommand = new GetNextOperationIdCommand();
        $requestExecutor->execute($getOperationIdCommand);
        $operationId = $getOperationIdCommand->getResult();

        $command = new ExportCommand($options, $handleResponse, $operationId, $getOperationIdCommand->getNodeTag());
        $requestExecutor->execute($command);

        return new Operation($requestExecutor, $requestExecutor->getConventions(), $operationId, $getOperationIdCommand->getNodeTag());
    }

    /**
     * Imports the backup files of a directory in order and waits for each import to complete.
     */
    public function importIncremental(DatabaseSmugglerImportOptions $options, string $fromDirectory): void
    {
        $files = BackupUtils::orderBackups(array_values(array_filter(
            glob(rtrim($fromDirectory, '/\\') . DIRECTORY_SEPARATOR . '*') ?: [],
            fn(string $file) => is_file($file) && BackupUtils::isBackupFile($file)
        )));

        if (empty($files)) {
            return;
        }

        $oldOperateOnTypes = self::configureOptionsForIncrementalImport($options);

        $lastFile = array_pop($files);
        foreach ($files as $file) {
            $this->import($options, $file)->waitForCompletion();
        }

        $options->setOperateOnTypes($oldOperateOnTypes);

        $this->import($options, $lastFile)->waitForCompletion();
    }

    /**
     * @return array<DatabaseItemType> the types to restore for the last file
     */
    public static function configureOptionsForIncrementalImport(DatabaseSmugglerOptions $options): array
    {
        $types = array_map('strval', $options->getOperateOnTypes()->getArrayCopy());
        $types[] = 'Tombstones';
        $types[] = 'CompareExchangeTombstones';
        $types = array_values(array_unique($types));

        // indexes and subscriptions are imported from the last file only
        $options->setOperateOnTypes(array_values(array_diff($types, ['Indexes', 'Subscriptions'])));

        return DatabaseItemTypeSet::fromArray($types)->getArrayCopy();
    }

    /**
     * @param string|resource $from a file path or an open readable stream
     */
    public function import(DatabaseSmugglerImportOptions $options, mixed $from): Operation
    {
        if (is_resource($from)) {
            return $this->importFromStream($options, $from);
        }

        if (!is_string($from) || $from === '') {
            throw new IllegalArgumentException('Import source must be a file path or a stream resource.');
        }

        $stream = @fopen($from, 'rb');
        if ($stream === false) {
            throw new IllegalArgumentException("Could not open import file $from.");
        }

        try {
            return $this->importFromStream($options, $stream);
        } finally {
            fclose($stream);
        }
    }

    /**
     * @param resource $stream
     */
    private function importFromStream(DatabaseSmugglerImportOptions $options, $stream): Operation
    {
        $requestExecutor = $this->getRequestExecutor();

        $getOperationIdCommand = new GetNextOperationIdCommand();
        $requestExecutor->execute($getOperationIdCommand);
        $operationId = $getOperationIdCommand->getResult();

        $command = new ImportCommand($options, $stream, $operationId, $getOperationIdCommand->getNodeTag());
        $requestExecutor->execute($command);

        return new Operation($requestExecutor, $requestExecutor->getConventions(), $operationId, $getOperationIdCommand->getNodeTag());
    }

    private function getRequestExecutor(): RequestExecutor
    {
        if ($this->databaseName === null) {
            throw new IllegalStateException('Cannot use Smuggler without a database defined, did you forget to call forDatabase?');
        }

        return $this->requestExecutor ??= $this->store->getRequestExecutor($this->databaseName);
    }
}
