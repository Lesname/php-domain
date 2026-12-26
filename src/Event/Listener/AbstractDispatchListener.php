<?php

declare(strict_types=1);

namespace LesDomain\Event\Listener;

use Override;
use ReflectionClass;
use ReflectionException;
use LesDomain\Event\Event;
use LesDomain\Event\Listener\Exception\NoHandler;

/**
 * @deprecated
 */
abstract class AbstractDispatchListener implements Listener
{
    /**
     * @throws NoHandler
     */
    #[Override]
    public function handle(Event $event): void
    {
        $map = $this->getHandlerMap();

        if (!array_key_exists($event::class, $map)) {
            throw new NoHandler($event);
        }

        $handler = $map[$event::class];
        $handler($event);
    }

    /**
     * @return array<string, callable>
     *
     * @psalm-return array<class-string<Event>, callable($event): void>
     */
    abstract protected function getHandlerMap(): array;

    /**
     * @throws ReflectionException
     *
     * @return array<string>
     */
    public static function handles(): array
    {
        $ref = new ReflectionClass(static::class);
        $class = $ref->newInstanceWithoutConstructor();

        return array_keys($class->getHandlerMap());
    }
}
