<?php

declare(strict_types=1);

namespace LesDomain\Event\Publisher;

use Fiber;
use Override;
use Throwable;
use LesDomain\Event\Event;

/**
 * @psalm-mutable
 *
 * @deprecated move to MiddlewarePublisher
 */
final class FiberSubscriptionsPublisher extends AbstractSubscriptionsListener
{
    /**
     * @throws Throwable
     *
     * @psalm-impure
     */
    #[Override]
    public function publish(Event $event): void
    {
        $fibers = [];

        foreach ($this->getListenersForEvent($event) as $listener) {
            $fibers[] = new Fiber(static fn () => $listener->handle($event));
        }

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
        } while (count($fibers));
    }
}
