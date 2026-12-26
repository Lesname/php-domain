<?php

declare(strict_types=1);

namespace LesDomain\Event\Publisher\Middleware\Handler;

use LesDomain\Event\Event;

/**
 * @deprecated
 */
interface MiddlewareHandler
{
    /**
     * @param callable(Event $event): void $next
     */
    public function handle(Event $event, callable $next): void;
}
