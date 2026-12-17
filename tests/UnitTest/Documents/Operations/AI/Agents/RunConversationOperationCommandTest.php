<?php

namespace tests\RavenDB\UnitTest\Documents\Operations\AI\Agents;

use PHPUnit\Framework\TestCase;
use RavenDB\Documents\AI\TextPart;
use RavenDB\Documents\Commands\Batches\PutAttachmentCommandData;
use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\Operations\AI\Agents\RunConversationOperation;
use RavenDB\Documents\Operations\AI\Agents\RunConversationOperationCommand;
use RavenDB\Exceptions\IllegalStateException;
use RavenDB\Exceptions\RefusedToAnswerException;
use RavenDB\Http\ServerNode;

class RunConversationOperationCommandTest extends TestCase
{
    private array $chunks = [];

    public function testStreamingUrlAndIdentityConversationRaftId(): void
    {
        $command = $this->streamingCommand("Chats/");

        $node = new ServerNode();
        $node->setUrl("http://raven:8080");
        $node->setDatabase("db");

        $this->assertEquals(
            "http://raven:8080/databases/db/ai/agent?conversationId=Chats%2F&agentId=agent%201&changeVector=A%3A1&streaming=true&streamPropertyPath=Answer&cancelPendingActionTools=false",
            $command->createUrl($node)
        );
        $this->assertEquals('', $command->getRaftUniqueRequestId());
        $this->assertNotEmpty($this->streamingCommand("Chats|")->getRaftUniqueRequestId());
    }

    public function testStreamedChunksAreForwardedUntilTheFinalResult(): void
    {
        $command = $this->streamingCommand("Chats/");

        $command->readStreamedLines(['"Hel"', '', '"lo"', '{"ConversationId":"Chats/1-A","ChangeVector":"A:2","Response":{"Answer":"Hello"},"ActionRequests":[]}']);

        $this->assertEquals(["Hel", "lo"], $this->chunks);
        $this->assertEquals("Chats/1-A", $command->getResult()->getConversationId());
        $this->assertEquals(["Answer" => "Hello"], $command->getResult()->getResponse());
    }

    public function testErrorWrittenIntoTheStreamIsThrown(): void
    {
        $command = $this->streamingCommand("Chats/");

        $this->expectException(RefusedToAnswerException::class);
        $command->readStreamedLines(['"Hel"', '{"Type":"Raven.Client.Exceptions.RefusedToAnswerException","Message":"refused","Error":"refused","Refusal":"no","FinishReason":"content_filter"}']);
    }

    public function testStreamWithoutFinalResultThrows(): void
    {
        $this->expectException(IllegalStateException::class);
        $this->streamingCommand("Chats/")->readStreamedLines(['"Hel"']);
    }

    public function testAttachmentsAreSentAsMultipartAfterBodyAndCommands(): void
    {
        $operation = new RunConversationOperation(
            "agent",
            "Chats/1-A",
            [new TextPart("describe")],
            attachmentsCommands: [new PutAttachmentCommandData("__this__", "notes.txt", "attachment-content", "text/plain", null)]
        );
        $node = new ServerNode();
        $node->setUrl("http://raven:8080");
        $node->setDatabase("db");

        $options = $operation->getCommand(new DocumentConventions())->createRequest($node)->getOptions();
        $body = implode('', iterator_to_array($options['body'], false));

        $this->assertStringContainsString('multipart/form-data', implode(' ', $options['headers']));
        $main = strpos($body, 'name="main"');
        $commands = strpos($body, 'name="commands"');
        $attachment = strpos($body, "Command-Type: AttachmentStream");
        $this->assertTrue($main < $commands && $commands < $attachment);
        $this->assertStringContainsString('"Commands":[{', $body);
        $this->assertStringContainsString("attachment-content", substr($body, $attachment));
    }

    private function streamingCommand(string $conversationId): RunConversationOperationCommand
    {
        $operation = new RunConversationOperation(
            "agent 1",
            $conversationId,
            [new TextPart("hi")],
            changeVector: "A:1",
            streamPropertyPath: "Answer",
            streamedChunksCallback: function ($chunk) {
                $this->chunks[] = $chunk;
            },
            answerClass: 'array'
        );

        return $operation->getCommand(new DocumentConventions());
    }
}
