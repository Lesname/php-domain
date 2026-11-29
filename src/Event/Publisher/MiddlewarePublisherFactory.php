<?php

declare(strict_types=1);

namespace LesDomain\Event\Publisher;

use ReflectionClass;
use Psr\Container\ContainerInterface;
use LesDomain\Event\Publisher\Middleware\Handler\MiddlewareHandler;

final class MiddlewarePublisherFactory
{
    public function __invoke(ContainerInterface $container): MiddlewarePublisher
    {
        $config = $container->get('config');
        assert(is_array($config));
        assert(is_array($config[MiddlewarePublisher::class]));

        $settings = $config[MiddlewarePublisher::class];
        assert(is_array($settings['handlers']));

        return new MiddlewarePublisher(
            array_map(
                function (mixed $handlerClass) use ($container): MiddlewareHandler {
                    assert(is_string($handlerClass));
                    assert(is_subclass_of($handlerClass, MiddlewareHandler::class));

                    return (new ReflectionClass($handlerClass))
                        ->newLazyProxy(
                            static function () use ($container, $handlerClass): MiddlewareHandler {
                                $handler = $container->get($handlerClass);
                                assert($handler instanceof MiddlewareHandler);

                                return $handler;
                            }
                        );
                },
                $settings['handlers'],
            )
        );
    }
}
