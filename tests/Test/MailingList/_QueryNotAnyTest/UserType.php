<?php

namespace tests\RavenDB\Test\MailingList\_QueryNotAnyTest;

enum UserType: string
{
    case Manager = "Manager";
    case Permanent = "Permanent";
    case Contract = "Contract";
    case Developer = "Developer";
    case SeniorDeveloper = "SeniorDeveloper";
}
