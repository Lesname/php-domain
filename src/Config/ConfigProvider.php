<?php

declare(strict_types=1);

namespace LesDomain\Config;

use LesDomain\Event\Publisher;
use LesDomain\Event\Store;
use LesDomain\Event\Publisher\MiddlewarePublisher;
use LesDomain\Identifier\Generator\IdentifierGenerator;
use LesDomain\Identifier\Generator\Uuid6IdentifierGenerator;
use LesDomain\Identifier\Generator\Uuid7IdentifierGenerator;
use LesDomain\Event\Publisher\Middleware\Handler;

/**
 * @psalm-immutable
 */
final class ConfigProvider
{
    /**
     * @return array<string, mixed>
     *
     * @psalm-pure
     */
    public function __invoke(): array
    {
        return [
            'dependencies' => [
                'aliases' => [
                    Store\Store::class => Store\DbalStore::class,

                    Publisher\Publisher::class => Publisher\MiddlewarePublisher::class,

                    IdentifierGenerator::class => Uuid7IdentifierGenerator::class,
                ],
                'invokables' => [
                    Uuid6IdentifierGenerator::class => Uuid6IdentifierGenerator::class,
                    Uuid7IdentifierGenerator::class => Uuid7IdentifierGenerator::class,
                ],
                'factories' => [
                    Store\DbalStore::class => Store\DbalStoreFactory::class,

                    // @phpstan-ignore-next-line
                    Publisher\FiberSubscriptionsPublisher::class => Publisher\AbstractSubscriptionsPublisherFactory::class,
                    Publisher\MiddlewarePublisher::class => Publisher\MiddlewarePublisherFactory::class,

                    Handler\DbalTransactionalMiddlewareHandler::class => Handler\DbalTransactionalMiddlewareHandlerFactory::class,
                    Handler\FiberDelegateMiddlewareHandler::class => Handler\FiberDelegateMiddlewareHandlerFactory::class,
                ],
            ],
            MiddlewarePublisher::class => [
                'handlers' => [
                    ['class' => Handler\DbalTransactionalMiddlewareHandler::class, 'prio' => 9],
                    ['class' => Handler\FiberDelegateMiddlewareHandler::class, 'prio' => 0],
                ],
            ],
        ];
    }
}
