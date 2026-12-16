<?php

namespace RavenDB\Documents\Session;

use Closure;

interface GroupByDocumentQueryInterface
{
    function selectKey(?string $fieldName = null, ?string $projectedName = null): GroupByDocumentQueryInterface;

    function selectSum(?GroupByField $field, GroupByField ...$fields): DocumentQueryInterface;

    function selectCount(string $projectedName = 'count'): DocumentQueryInterface;

    function filter(Closure $builder, ?int $limit = null): GroupByDocumentQueryInterface;
}
