<?php

namespace tests\RavenDB\Test\MailingList\_StifTest;

enum LogTypeEnum: int
{
    case Usage = 1;
    case Changes = 2;
    case Error = 4;
    case Performance = 8;
    case Authentication = 16;
    case ProductError = 32;
    case ProductUsage = 64;
    case NewsItem = 128;
    case UserActivity = 256;
    case All = 511;
}
