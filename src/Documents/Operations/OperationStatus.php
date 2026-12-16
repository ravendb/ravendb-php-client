<?php

namespace RavenDB\Documents\Operations;

enum OperationStatus: string
{
    case InProgress = 'InProgress';
    case Completed = 'Completed';
    case Faulted = 'Faulted';
    case Canceled = 'Canceled';
}
