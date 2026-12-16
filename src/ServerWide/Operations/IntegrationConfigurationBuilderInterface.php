<?php

namespace RavenDB\ServerWide\Operations;

interface IntegrationConfigurationBuilderInterface
{
    public function configurePostgreSql(object|array $configuration): IntegrationConfigurationBuilderInterface;
}
