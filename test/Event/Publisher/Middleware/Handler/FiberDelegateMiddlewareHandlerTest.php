<?php

declare(strict_types=1);

namespace LesDomainTest\Event\Publisher\Middleware\Handler;

use Fiber;
use LesDomain\Event\Event;
use LesDomain\Event\Listener\Listener;
use LesDomain\Event\Publisher\Middleware\Handler\FiberDelegateMiddlewareHandler;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(FiberDelegateMiddlewareHandler::class)]
class FiberDelegateMiddlewareHandlerTest extends TestCase
{
    public function testHandle(): void
    {
        $event = $this->createMock(Event::class);

        $notHandledListener = $this->createMock(Listener::class);
        $notHandledListener
            ->expects(self::never())
            ->method('handle');

        $handleListener = $this->createMock(Listener::class);
        $handleListener
            ->expects(self::once())
            ->method('handle')
            ->with($event);

        $fiberListener = new class implements Listener {
            public int $called = 0;

            #[\Override]
            public function handle(Event $event): void
            {
                $this->called++;

                Fiber::suspend();
            }
        };

        $handler = new FiberDelegateMiddlewareHandler(
            [
                Event::class => [
                    $notHandledListener,
                ],
                $event::class => [
                    $fiberListener,
                    $handleListener,
                ],
            ],
        );

        $nextCalls = 0;

        $next = static function () use (&$nextCalls): void {
            $nextCalls++;
        };

        self::assertSame(0, $nextCalls);

        $handler->handle($event, $next);

        self::assertSame(1, $fiberListener->called);
        self::assertSame(1, $nextCalls);
    }
}
