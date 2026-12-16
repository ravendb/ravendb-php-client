<?php

namespace RavenDB\ServerWide\Operations;

interface BackupConfigurationBuilderInterface
{
    public function addPeriodicBackup(object|array $configuration): BackupConfigurationBuilderInterface;
}
