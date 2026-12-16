<?php

namespace tests\RavenDB\Test\Issues;

use PHPUnit\Framework\Attributes\DataProvider;
use RavenDB\Documents\Smuggler\DatabaseSmugglerExportOptions;
use RavenDB\Documents\Smuggler\DatabaseSmugglerImportOptions;
use RavenDB\Documents\Smuggler\ExportCompressionAlgorithm;
use RavenDB\ServerWide\DatabaseRecord;
use tests\RavenDB\Infrastructure\Entity\Company;
use tests\RavenDB\RemoteTestBase;

class RavenDB_21523Test extends RemoteTestBase
{
    private const MAGIC_BYTES = [
        'Gzip' => "\x1f\x8b",
        'Zstd' => "\x28\xb5\x2f\xfd",
    ];

    private string $defaultAlgorithm = 'Zstd';

    protected function customizeDbRecord(DatabaseRecord &$dbRecord): void
    {
        $settings = $dbRecord->getSettings();
        $settings['Export.Compression.Algorithm'] = $this->defaultAlgorithm;
        $dbRecord->setSettings($settings);
    }

    public static function exportAlgorithms(): array
    {
        return [
            'gzip default, zstd export' => ['Gzip', 'Zstd'],
            'gzip default, gzip export' => ['Gzip', 'Gzip'],
            'gzip default, default export' => ['Gzip', null],
            'zstd default, gzip export' => ['Zstd', 'Gzip'],
            'zstd default, default export' => ['Zstd', null],
        ];
    }

    #[DataProvider('exportAlgorithms')]
    public function testCanExportImportClient(string $defaultAlgorithm, ?string $exportAlgorithm): void
    {
        $this->defaultAlgorithm = $defaultAlgorithm;

        $exportFile = tempnam(sys_get_temp_dir(), 'ravendb-smuggler-');
        try {
            $store = $this->getDocumentStore('smuggler');
            try {
                $session = $store->openSession();
                try {
                    $company = new Company();
                    $company->setName('HR');
                    $session->store($company, 'companies/1');
                    $session->saveChanges();
                } finally {
                    $session->close();
                }

                $options = new DatabaseSmugglerExportOptions();
                if ($exportAlgorithm !== null) {
                    $options->setCompressionAlgorithm(new ExportCompressionAlgorithm($exportAlgorithm));
                }
                $store->smuggler()->export($options, $exportFile)->waitForCompletion(15);
            } finally {
                $store->close();
            }

            $expectedMagic = self::MAGIC_BYTES[$exportAlgorithm ?? $defaultAlgorithm];
            $this->assertSame($expectedMagic, file_get_contents($exportFile, false, null, 0, strlen($expectedMagic)));

            $store = $this->getDocumentStore('smuggler');
            try {
                $store->smuggler()->import(new DatabaseSmugglerImportOptions(), $exportFile)->waitForCompletion(15);

                $session = $store->openSession();
                try {
                    $this->assertEquals('HR', $session->load(Company::class, 'companies/1')->getName());
                } finally {
                    $session->close();
                }
            } finally {
                $store->close();
            }
        } finally {
            @unlink($exportFile);
        }
    }
}
