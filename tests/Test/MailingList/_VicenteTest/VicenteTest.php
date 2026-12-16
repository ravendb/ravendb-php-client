<?php

namespace tests\RavenDB\Test\MailingList\_VicenteTest;

use tests\RavenDB\RemoteTestBase;

class VicenteTest extends RemoteTestBase
{
    private const QUERY = "CTOTurning a dream into a web :)\r\nhttps://www.talentous.comSenior consultantWorking as software architect and senior developer in Raona key accounts.Software Design Engineer•\tIn this company, I worked as software design engineer developing software projects with Microsoft Visual Studio 2008/2010, SQL Server 2008, Visual C# & LINQ and Entity Framework. I participated in the whole software project lifecycle, performing design, implementation and modification tasks. Also, I did load testing and software debug and optimization. \r\n\r\n•\tFull customer satisfaction through technical and personal skills demonstrated.\r\n\r\n•\tAttendance at several internal training workshops on advanced use of Microsoft Entity Framework and N-layer architecture domain oriented and Microsoft SQL Server 2008.\r\n\r\n•\tMicrosoft development technologies and security development trainer.Hardware support technician";

    public function testCanQuery(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $items = $session->query(Item::class)
                    ->search("name", self::QUERY)
                    ->toList();

                $this->assertCount(0, $items);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
