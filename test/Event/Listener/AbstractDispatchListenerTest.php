<?php

declare(strict_types=1);

namespace LesDomainTest\Event\Listener;

use LesDomain\Event\Event;
use LesDomain\Event\Listener\Exception\NoHandler;
use LesDomain\Event\Listener\AbstractDispatchListener;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(AbstractDispatchListener::class)]
class AbstractDispatchListenerTest extends TestCase
{
    public function testHandle(): void
    {
        $event = $this->createMock(Event::class);

        $call = 0;

        $fn = function (Event $passed) use ($event, &$call) {
            self::assertSame($event, $passed);
            $call++;
        };

        $class = new class ($event, $fn) extends AbstractDispatchListener {
            public function __construct(
                private Event $event,
                private $fn,
            ) {}

            #[\Override]
            protected function getHandlerMap(): array
            {
                return [$this->event::class => $this->fn];
            }
        };

        self::assertSame(0, $call);

        $class->handle($event);

        self::assertSame(1, $call);
    }

    public function testNoHandler(): void
    {
        $this->expectException(NoHandler::class);

        $event = $this->createMock(Event::class);

        $class = new class () extends AbstractDispatchListener {
            #[\Override]
            protected function getHandlerMap(): array
            {
                return [];
            }
        };

        $class->handle($event);
    }

    public function testHandles(): void
    {
        $class = new class extends AbstractDispatchListener {
            #[\Override]
            protected function getHandlerMap(): array
            {
                return ['foo' => static fn () => null];
            }
        };

        self::assertSame(['foo'], $class::handles());
    }
}
