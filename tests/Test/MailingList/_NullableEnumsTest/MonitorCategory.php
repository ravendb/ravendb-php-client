<?php

namespace tests\RavenDB\Test\MailingList\_NullableEnumsTest;

enum MonitorCategory: string
{
    case Normal = "Normal";
    case WideScreen = "WideScreen";
}
