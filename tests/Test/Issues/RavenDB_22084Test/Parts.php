<?php

namespace tests\RavenDB\Test\Issues\RavenDB_22084Test;

enum Parts: int
{
    case Engine = 42;
    case Gears = 102;
    case Breaks = 206;
}
