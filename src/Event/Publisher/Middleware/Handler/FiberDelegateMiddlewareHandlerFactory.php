<?php

declare(strict_types=1);

namespace LesDomain\Event\Publisher\Middleware\Handler;

use ReflectionClass;
use LesDomain\Event\Event;
use Psr\Container\ContainerInterface;
use LesDomain\Event\Listener\Listener;

/**
 * @deprecated
 */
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

            $listener = $this->getListener($container, $listenerClass);

            foreach ($events as $event) {
                assert(is_string($event) && is_subclass_of($event, Event::class));

                $subscriptions[$event][] = $listener;
            }
        }

        return new FiberDelegateMiddlewareHandler($subscriptions);
    }

    /**
     * @param class-string<Listener> $class
     */
    private function getListener(ContainerInterface $container, string $class): Listener
    {
        return (new ReflectionClass($class))
            ->newLazyProxy(
                static function () use ($container, $class): Listener {
                    $listener = $container->get($class);
                    assert($listener instanceof Listener);

                    $refClass = new ReflectionClass($listener);

                    return $refClass->isUninitializedLazyObject($listener)
                        ? $refClass->initializeLazyObject($listener)
                        : $listener;
                }
            );
    }
}
