<?php

namespace tests\RavenDB\UnitTest\Documents\AI;

use PHPUnit\Framework\TestCase;
use RavenDB\Documents\AI\AiConversation;
use RavenDB\Documents\AI\AiHandleErrorStrategy;
use RavenDB\Documents\AI\AiOutputOptions;
use RavenDB\Documents\AI\UnhandledActionEventArgs;
use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\Operations\AI\Agents\AiAgentActionRequest;
use RavenDB\Documents\Operations\AI\Agents\ConversationResult;
use RavenDB\Documents\Operations\AI\Agents\RunConversationOperation;
use RavenDB\Documents\Operations\MaintenanceOperationExecutor;
use RavenDB\Exceptions\IllegalStateException;
use RuntimeException;

class AiConversationTest extends TestCase
{
    private DocumentConventions $conventions;
    /** @var array[] request bodies sent to the server */
    private array $sentBodies = [];
    /** @var array[] server replies, consumed in order */
    private array $replies = [];

    protected function setUp(): void
    {
        $this->conventions = new DocumentConventions();
    }

    public function testHandleSendsTheHandlerResultAndRunsUntilDone(): void
    {
        $this->replies = [
            self::reply(null, [self::action("t1", "lookup", '{"Id":"orders/1"}')]),
            self::reply("The order shipped", []),
        ];

        $conversation = $this->conversation();
        $conversation->setUserPrompt("Where is my order?");
        $conversation->handle("lookup", fn(array $args) => ["Status" => "Shipped", "Id" => $args["Id"]]);

        $answer = $conversation->run();

        $this->assertTrue($answer->getStatus()->isDone());
        $this->assertEquals("The order shipped", $answer->getAnswer());
        $this->assertCount(2, $this->sentBodies);
        $this->assertEquals([["type" => "text", "text" => "Where is my order?"]], $this->sentBodies[0]["UserPrompt"]);
        $this->assertEquals(["NoSchema" => true], $this->sentBodies[0]["OutputOptions"]);
        $this->assertEquals([], $this->sentBodies[1]["UserPrompt"]);
        $this->assertEquals([["ToolId" => "t1", "Content" => '{"Status":"Shipped","Id":"orders\/1"}']], $this->sentBodies[1]["ActionResponses"]);
        $this->assertEquals("Conversations/1-A", $conversation->getId());
        $this->assertEquals("A:1", $conversation->getChangeVector());
    }

    public function testAlreadyDispatchedToolCallsAreNotInvokedAgain(): void
    {
        $this->replies = [
            self::reply(null, [self::action("t1", "audit", "{}")]),
            self::reply(null, [self::action("t1", "audit", "{}"), self::action("t2", "audit", "{}")]),
            self::reply("done", []),
        ];

        $calls = [];
        $conversation = $this->conversation();
        $conversation->setUserPrompt("go");
        $conversation->handle("audit", function (AiAgentActionRequest $request, array $args) use (&$calls) {
            $calls[] = $request->getToolId();
            return "ok";
        });

        $conversation->run();

        $this->assertEquals(["t1", "t2"], $calls);
    }

    public function testHandlerErrorsAreSentToTheModelByDefault(): void
    {
        $this->replies = [
            self::reply(null, [self::action("t1", "fail", "{}")]),
            self::reply("sorry", []),
        ];

        $conversation = $this->conversation();
        $conversation->setUserPrompt("go");
        $conversation->handle("fail", function () {
            throw new RuntimeException("boom", 0, new RuntimeException("inner"));
        });

        $conversation->run();

        $this->assertEquals("RuntimeException: boom\n  RuntimeException: inner", $this->sentBodies[1]["ActionResponses"][0]["Content"]);
    }

    public function testRaiseImmediatelyRethrowsHandlerErrors(): void
    {
        $this->replies = [self::reply(null, [self::action("t1", "fail", "{}")])];

        $conversation = $this->conversation();
        $conversation->setUserPrompt("go");
        $conversation->handle("fail", function () {
            throw new RuntimeException("boom");
        }, AiHandleErrorStrategy::raiseImmediately());

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage("boom");
        $conversation->run();
    }

    public function testUnhandledActionThrowsWithoutListener(): void
    {
        $this->replies = [self::reply(null, [self::action("t1", "unknown", "{}")])];

        $conversation = $this->conversation();
        $conversation->setUserPrompt("go");

        $this->expectException(IllegalStateException::class);
        $this->expectExceptionMessage("There is no action defined for action 'unknown'");
        $conversation->run();
    }

    public function testUnhandledActionListenerCanRespond(): void
    {
        $this->replies = [
            self::reply(null, [self::action("t1", "unknown", "{}")]),
            self::reply("done", []),
        ];

        $conversation = $this->conversation();
        $conversation->setUserPrompt("go");
        $conversation->addOnUnhandledActionListener(function (UnhandledActionEventArgs $args) {
            $args->getSender()->addActionResponse($args->getAction()->getToolId(), "handled");
        });

        $this->assertEquals("done", $conversation->run()->getAnswer());
        $this->assertEquals("handled", $this->sentBodies[1]["ActionResponses"][0]["Content"]);
    }

    public function testActionsWithoutResponsesAreReturnedToTheCaller(): void
    {
        $this->replies = [
            self::reply(null, [self::action("t1", "approve", '{"Amount":10}')]),
            self::reply("approved", []),
        ];

        $conversation = $this->conversation();
        $conversation->setUserPrompt("refund");
        $received = null;
        $conversation->receive("approve", function (AiAgentActionRequest $request, array $args) use (&$received) {
            $received = $args;
        });

        $answer = $conversation->run();

        $this->assertTrue($answer->getStatus()->isActionRequired());
        $this->assertEquals(["Amount" => 10], $received);
        $this->assertCount(1, $this->sentBodies);
        $this->assertEquals("t1", $conversation->requiredActions()[0]->getToolId());

        $conversation->addActionResponse("t1", "yes");
        $this->assertEquals("approved", $conversation->run()->getAnswer());
    }

    public function testRunWithSampleObjectMapsTheAnswer(): void
    {
        $this->replies = [self::reply(["answer" => "42", "relevant" => true], [])];

        $conversation = $this->conversation();
        $conversation->setUserPrompt("question");

        $answer = $conversation->runWithSchema(new SampleAnswer());

        $this->assertInstanceOf(SampleAnswer::class, $answer->getAnswer());
        $this->assertEquals("42", $answer->getAnswer()->getAnswer());
        $this->assertTrue($answer->getAnswer()->isRelevant());
        $this->assertEquals('{"answer":null,"relevant":false}', $this->sentBodies[0]["OutputOptions"]["SampleObject"]);
    }

    public function testNoSchemaCannotBeCombinedWithAStructuredAnswer(): void
    {
        $this->expectException(IllegalStateException::class);
        $this->conversation()->runWithSchema(AiOutputOptions::withNoSchema(), SampleAnswer::class);
    }

    public function testNewConversationHasNoIdBeforeRun(): void
    {
        $this->expectException(IllegalStateException::class);
        $this->conversation()->getId();
    }

    private function conversation(): AiConversation
    {
        $executor = $this->createStub(MaintenanceOperationExecutor::class);
        $executor->method('send')->willReturnCallback(function (RunConversationOperation $operation) {
            $this->sentBodies[] = $operation->getCommand($this->conventions)->createBody();
            $reply = array_shift($this->replies) ?? throw new RuntimeException("Unexpected request");
            return ConversationResult::fromJson($reply["json"], $reply["answerClass"] ?? $this->answerClassOf($operation), $this->conventions);
        });

        return new AiConversation($executor, $this->conventions, "shop-agent", "Conversations/");
    }

    private function answerClassOf(RunConversationOperation $operation): ?string
    {
        return (fn() => $this->answerClass)->call($operation);
    }

    private static function reply(mixed $response, array $actionRequests): array
    {
        return ["json" => [
            "ConversationId" => "Conversations/1-A",
            "ChangeVector" => "A:1",
            "Response" => $response,
            "Usage" => ["PromptTokens" => 1, "CompletionTokens" => 1, "TotalTokens" => 2],
            "Elapsed" => "00:00:01.5000000",
            "ActionRequests" => $actionRequests,
        ]];
    }

    private static function action(string $toolId, string $name, string $arguments): array
    {
        return ["ToolId" => $toolId, "Name" => $name, "Arguments" => $arguments, "Type" => "UserAction"];
    }
}

class SampleAnswer
{
    private ?string $answer = null;
    private bool $relevant = false;

    public function getAnswer(): ?string
    {
        return $this->answer;
    }

    public function setAnswer(?string $answer): void
    {
        $this->answer = $answer;
    }

    public function isRelevant(): bool
    {
        return $this->relevant;
    }

    public function setRelevant(bool $relevant): void
    {
        $this->relevant = $relevant;
    }
}
