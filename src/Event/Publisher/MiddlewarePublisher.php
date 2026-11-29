<?php

declare(strict_types=1);

namespace LesDomain\Event\Publisher;

use RuntimeException;
use LesDomain\Event\Event;
use LesDomain\Event\Listener\Listener;
use LesDomain\Event\Publisher\Middleware\Handler\MiddlewareHandler;

/**
 * @psalm-mutable
 */
final class MiddlewarePublisher implements Publisher
{
    /**
     * @param array<MiddlewareHandler> $handlers
     */
    public function __construct(private readonly array $handlers)
    {}

    #[\Override]
    public function publish(Event $event): void
    {
        $next = static fn(): null => null;

        foreach (array_reverse($this->handlers) as $handler) {
            $next = function (Event $event) use ($handler, $next): void {
                $handler->handle($event, $next);
            };
        }

        $next($event);
    }

    /**
     * @deprecated
     *
     * @psalm-capabilities read-props
     */
    #[\Override]
    public function getSubscriptions(): array
    {
        throw new RuntimeException();
    }
}
