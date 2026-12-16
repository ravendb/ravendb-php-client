<?php

namespace tests\RavenDB\Test\Issues\RavenDB_22084Test;

enum Status: int
{
    case None = 0;
    case Good = 1;
    case Bad = 2;
}
