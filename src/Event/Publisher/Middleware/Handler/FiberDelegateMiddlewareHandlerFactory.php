<?php

declare(strict_types=1);

namespace LesDomain\Event\Publisher\Middleware\Handler;

use ReflectionClass;
use LesDomain\Event\Event;
use Psr\Container\ContainerInterface;
use LesDomain\Event\Listener\Listener;

final class FiberDelegateMiddlewareHandlerFactory
{
    public const string CONFIG_KEY = 'eventSubscriptions';

    public function __invoke(ContainerInterface $container): FiberDelegateMiddlewareHandler
    {
        $config = $container->get('config');
        assert(is_array($config));
        assert(is_array($config[self::CONFIG_KEY]));

        $subscriptions = [];

        foreach ($config[self::CONFIG_KEY] as $listenerClass => $events) {
            assert(is_string($listenerClass) && is_subclass_of($listenerClass, Listener::class));
            assert(is_iterable($events));

            $listenerClass = (new ReflectionClass($listenerClass))
                ->newLazyProxy(
                    static function () use ($container, $listenerClass): Listener {
                        $listener = $container->get($listenerClass);
                        assert($listener instanceof Listener);

                        return $listener;
                    }
                );

            foreach ($events as $event) {
                assert(is_string($event) && is_subclass_of($event, Event::class));

                $subscriptions[$event][] = $listenerClass;
            }
        }

        return new FiberDelegateMiddlewareHandler($subscriptions);
    }
}
