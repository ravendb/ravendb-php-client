<?php

namespace RavenDB\ServerWide\Operations;

interface ConnectionStringConfigurationBuilderInterface
{
    public function addRavenConnectionString(object|array $connectionString): ConnectionStringConfigurationBuilderInterface;

    public function addSqlConnectionString(object|array $connectionString): ConnectionStringConfigurationBuilderInterface;

    public function addOlapConnectionString(object|array $connectionString): ConnectionStringConfigurationBuilderInterface;

    public function addElasticSearchConnectionString(object|array $connectionString): ConnectionStringConfigurationBuilderInterface;

    public function addQueueConnectionString(object|array $connectionString): ConnectionStringConfigurationBuilderInterface;

    public function addSnowflakeConnectionString(object|array $connectionString): ConnectionStringConfigurationBuilderInterface;

    public function addAiConnectionString(object|array $connectionString): ConnectionStringConfigurationBuilderInterface;
}
