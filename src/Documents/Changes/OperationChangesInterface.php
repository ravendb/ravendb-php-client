<?php

namespace RavenDB\Documents\Changes;

interface OperationChangesInterface
{
    public function forOperationId(int $operationId): ChangesObservableInterface;

    public function forAllOperations(): ChangesObservableInterface;
}
