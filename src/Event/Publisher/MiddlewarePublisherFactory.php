<?php

declare(strict_types=1);

namespace LesDomain\Event\Publisher;

use ReflectionClass;
use SplPriorityQueue;
use ReflectionException;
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

        // @phpstan-ignore argument.type
        return new MiddlewarePublisher($this->getHandlers($container, $settings['handlers']));
    }

    /**
     * @param array<mixed> $handlers
     *
     * @return array<MiddlewareHandler>
     *
     * @throws ReflectionException
     */
    private function getHandlers(ContainerInterface $container, array $handlers): iterable
    {
        $queue = new SplPriorityQueue();

        foreach ($handlers as $handlerSetting) {
            assert(is_array($handlerSetting));
            assert(is_int($handlerSetting['prio']));
            assert(is_string($handlerSetting['class']));
            assert(is_subclass_of($handlerSetting['class'], MiddlewareHandler::class));

            $queue->insert(
                (new ReflectionClass($handlerSetting['class']))
                    ->newLazyProxy(
                        static function () use ($container, $handlerSetting): MiddlewareHandler {
                            $handler = $container->get($handlerSetting['class']);
                            assert($handler instanceof MiddlewareHandler);

                            return $handler;
                        }
                    ),
                $handlerSetting['prio'],
            );
        }

        // @phpstan-ignore return.type
        return iterator_to_array($queue, false);
    }
}
