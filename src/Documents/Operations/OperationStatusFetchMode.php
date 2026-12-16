<?php

namespace RavenDB\Documents\Operations;

enum OperationStatusFetchMode
{
    case ChangesApi;
    case Polling;
}
