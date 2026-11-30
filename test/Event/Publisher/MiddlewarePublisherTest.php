<?php

declare(strict_types=1);

namespace LesDomainTest\Event\Publisher;

use LesDomain\Event\Event;
use LesDomain\Event\Publisher\MiddlewarePublisher;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\CoversClass;
use LesDomain\Event\Publisher\Middleware\Handler\MiddlewareHandler;

#[CoversClass(MiddlewarePublisher::class)]
class MiddlewarePublisherTest extends TestCase
{
    public function testPublish(): void
    {
        $event = $this->createMock(Event::class);

        $fHandlerCall = 0;
        $sHandlerCall = 0;

        $fHandler = $this->createMock(MiddlewareHandler::class);
        $fHandler
            ->expects(self::once())
            ->method('handle')
            ->willReturnCallback(
                function (Event $gottenEvent, callable $next) use ($event, &$fHandlerCall, &$sHandlerCall): void {
                    self::assertSame($event, $gottenEvent);

                    self::assertSame(0, $fHandlerCall);
                    self::assertSame(0, $sHandlerCall);

                    $fHandlerCall++;

                    $next($gottenEvent);

                    $fHandlerCall++;

                    self::assertSame(2, $fHandlerCall);
                    self::assertSame(2, $sHandlerCall);
                }
            );

        $sHandler = $this->createMock(MiddlewareHandler::class);
        $sHandler
            ->expects(self::once())
            ->method('handle')
            ->willReturnCallback(
                function (Event $gottenEvent, callable $next) use ($event, &$fHandlerCall, &$sHandlerCall): void {
                    self::assertSame($event, $gottenEvent);

                    self::assertSame(1, $fHandlerCall);
                    self::assertSame(0, $sHandlerCall);

                    $sHandlerCall++;

                    $next($gottenEvent);

                    $sHandlerCall++;

                    self::assertSame(1, $fHandlerCall);
                    self::assertSame(2, $sHandlerCall);
                }
            );

        $publisher = new MiddlewarePublisher(
            [
                $fHandler,
                $sHandler,
            ],
        );

        $publisher->publish($event);
    }
}
