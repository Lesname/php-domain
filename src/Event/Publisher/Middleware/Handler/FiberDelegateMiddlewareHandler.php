<?php

declare(strict_types=1);

namespace LesDomain\Event\Publisher\Middleware\Handler;

use Fiber;
use Override;
use Throwable;
use LesDomain\Event\Event;
use LesDomain\Event\Listener\Listener;

/**
 * @deprecated
 */
final class FiberDelegateMiddlewareHandler implements MiddlewareHandler
{
    /**
     * @param array<class-string<Event>, array<Listener>> $subscriptions
     *
     * @psalm-pure
     */
    final public function __construct(private readonly array $subscriptions)
    {}

    /**
     * @throws Throwable
     */
    #[Override]
    public function handle(Event $event, callable $next): void
    {
        $fibers = array_map(
            static fn (Listener $listener) => new Fiber(static fn () => $listener->handle($event)),
            $this->subscriptions[$event::class] ?? [],
        );

        do {
            foreach ($fibers as $key => $fiber) {
                if (!$fiber->isStarted()) {
                    $fiber->start();
                } elseif ($fiber->isSuspended()) {
                    $fiber->resume();
                }

                if ($fiber->isTerminated()) {
                    unset($fibers[$key]);
                }
            }
        } while (count($fibers) > 0);

        $next($event);
    }
}
