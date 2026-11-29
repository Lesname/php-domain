<?php

declare(strict_types=1);

namespace LesDomainTest\Event\Publisher\Middleware\Handler;

use Throwable;
use LesDomain\Event\Event;
use Doctrine\DBAL\Connection;
use LesDomain\Event\Publisher\Middleware\Handler\DbalTransactionalMiddlewareHandler;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(DbalTransactionalMiddlewareHandler::class)]
class DbalTransactionalMiddlewareHandlerTest extends TestCase
{
    public function testHandleCommitsTransactionOnSuccess(): void
    {
        $db = $this->createMock(Connection::class);
        $db->expects($this->once())->method('beginTransaction');
        $db->expects($this->once())->method('commit');
        $db->expects($this->never())->method('rollBack');

        $handler = new DbalTransactionalMiddlewareHandler($db);

        $event = $this->createMock(Event::class);
        $next = fn($receivedEvent) => $this->assertSame($event, $receivedEvent);

        $handler->handle($event, $next);
    }

    public function testHandleRollsBackTransactionOnException(): void
    {
        $db = $this->createMock(Connection::class);
        $db->expects($this->once())->method('beginTransaction');
        $db->expects($this->never())->method('commit');
        $db->expects($this->once())->method('rollBack');

        $handler = new DbalTransactionalMiddlewareHandler($db);

        $event = $this->createMock(Event::class);
        $next = function () {
            throw new \RuntimeException('Test exception');
        };

        $this->expectException(Throwable::class);

        $handler->handle($event, $next);
    }
}
