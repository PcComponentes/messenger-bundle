<?php
declare(strict_types=1);

namespace PcComponentes\SymfonyMessengerBundle\Tests\Middleware;

use PcComponentes\SymfonyMessengerBundle\Middleware\ExpectedFlowMiddleware;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Messenger\Bridge\Amqp\Transport\AmqpReceivedStamp;
use Symfony\Component\Messenger\Envelope;
use Symfony\Component\Messenger\Exception\UnrecoverableMessageHandlingException;
use Symfony\Component\Messenger\Middleware\MiddlewareInterface;
use Symfony\Component\Messenger\Middleware\StackMiddleware;

final class ExpectedFlowMiddlewareTest extends TestCase
{
    public function testAcknowledgesAnExpectedFailureOnlyForReceivedAmqpMessages(): void
    {
        $failure = new UnrecoverableMessageHandlingException('expected');
        $next = $this->createStub(MiddlewareInterface::class);
        $next->method('handle')->willThrowException($failure);
        $middleware = new ExpectedFlowMiddleware();
        $message = new Envelope(new \stdClass());
        $received = $message->with(new AmqpReceivedStamp(new \AMQPEnvelope(), 'queue'));

        self::assertSame($received, $middleware->handle($received, new StackMiddleware($next)));

        $this->expectExceptionObject($failure);
        $middleware->handle($message, new StackMiddleware($next));
    }
}
