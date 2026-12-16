<?php

namespace RavenDB\ServerWide\Operations;

interface EtlConfigurationBuilderInterface
{
    public function addRavenEtl(object|array $configuration): EtlConfigurationBuilderInterface;

    public function addSqlEtl(object|array $configuration): EtlConfigurationBuilderInterface;

    public function addElasticSearchEtl(object|array $configuration): EtlConfigurationBuilderInterface;

    public function addOlapEtl(object|array $configuration): EtlConfigurationBuilderInterface;

    public function addQueueEtl(object|array $configuration): EtlConfigurationBuilderInterface;

    public function addSnowflakeEtl(object|array $configuration): EtlConfigurationBuilderInterface;

    public function addEmbeddingsGeneration(object|array $configuration): EtlConfigurationBuilderInterface;
}
