<?php

namespace RavenDB\Documents\Smuggler;

use RavenDB\Constants\DocumentsPeriodicBackup;

class BackupUtils
{
    private const LEGACY_INCREMENTAL_BACKUP_EXTENSION = 'ravendb-incremental-dump';
    private const LEGACY_FULL_BACKUP_EXTENSION = 'ravendb-full-dump';

    public static function isBackupFile(string $filePath): bool
    {
        return self::extensionIn($filePath, [
            DocumentsPeriodicBackup::INCREMENTAL_BACKUP_EXTENSION,
            DocumentsPeriodicBackup::ENCRYPTED_INCREMENTAL_BACKUP_EXTENSION,
            DocumentsPeriodicBackup::FULL_BACKUP_EXTENSION,
            DocumentsPeriodicBackup::ENCRYPTED_FULL_BACKUP_EXTENSION,
            self::LEGACY_INCREMENTAL_BACKUP_EXTENSION,
            self::LEGACY_FULL_BACKUP_EXTENSION,
        ]);
    }

    public static function isFullBackupOrSnapshot(string $filePath): bool
    {
        return self::extensionIn($filePath, [
            DocumentsPeriodicBackup::FULL_BACKUP_EXTENSION,
            DocumentsPeriodicBackup::ENCRYPTED_FULL_BACKUP_EXTENSION,
            DocumentsPeriodicBackup::SNAPSHOT_EXTENSION,
            DocumentsPeriodicBackup::ENCRYPTED_SNAPSHOT_EXTENSION,
        ]);
    }

    public static function isIncrementalBackupFile(string $filePath): bool
    {
        return self::extensionIn($filePath, [
            DocumentsPeriodicBackup::INCREMENTAL_BACKUP_EXTENSION,
            DocumentsPeriodicBackup::ENCRYPTED_INCREMENTAL_BACKUP_EXTENSION,
            self::LEGACY_INCREMENTAL_BACKUP_EXTENSION,
        ]);
    }

    /**
     * Orders by file name without extension, then full backups and snapshots before incrementals, then by modification time.
     *
     * @param array<string> $files
     * @return array<string>
     */
    public static function orderBackups(array $files): array
    {
        usort($files, function (string $a, string $b) {
            $byName = strcmp(pathinfo($a, PATHINFO_FILENAME), pathinfo($b, PATHINFO_FILENAME));
            if ($byName !== 0) {
                return $byName;
            }

            $byExtension = self::compareExtensions($a, $b);
            if ($byExtension !== 0) {
                return $byExtension;
            }

            return (@filemtime($a) ?: 0) <=> (@filemtime($b) ?: 0);
        });

        return $files;
    }

    private static function compareExtensions(string $a, string $b): int
    {
        $extensionA = strtolower(pathinfo($a, PATHINFO_EXTENSION));
        $extensionB = strtolower(pathinfo($b, PATHINFO_EXTENSION));

        if ($extensionA === $extensionB) {
            return 0;
        }

        $fullFirst = self::isFullBackupOrSnapshot($a);
        if ($fullFirst !== self::isFullBackupOrSnapshot($b)) {
            return $fullFirst ? -1 : 1;
        }

        return strcmp($extensionA, $extensionB);
    }

    private static function extensionIn(string $filePath, array $extensions): bool
    {
        $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
        foreach ($extensions as $candidate) {
            if ($extension === strtolower(ltrim($candidate, '.'))) {
                return true;
            }
        }

        return false;
    }
}
