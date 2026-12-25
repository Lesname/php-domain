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
     * @param class-string<IdentifierGenerator> $useIdentifierGenerator
     * @param class-string<Publisher\Publisher> $usePublisher
     * @param class-string<Store\Store> $useStore
     */
    public function __construct(
        // @phpstan-ignore parameter.deprecatedInterface,classConstant.deprecatedClass
        private readonly string $useIdentifierGenerator = Uuid7IdentifierGenerator::class,
        private readonly string $usePublisher = Publisher\MiddlewarePublisher::class,
        private readonly string $useStore = Store\DbalStore::class,
        private readonly bool $enableDbalTransaction = true,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function __invoke(): array
    {
        return [
            'dependencies' => [
                'aliases' => [
                    // @phpstan-ignore-next-line classConstant.deprecatedClass
                    IdentifierGenerator::class => $this->useIdentifierGenerator,
                    Publisher\Publisher::class => $this->usePublisher,
                    Store\Store::class => $this->useStore,
                ],
                'invokables' => [
                    // @phpstan-ignore-next-line classConstant.deprecatedClass
                    Uuid6IdentifierGenerator::class => Uuid6IdentifierGenerator::class,
                    // @phpstan-ignore-next-line classConstant.deprecatedClass
                    Uuid7IdentifierGenerator::class => Uuid7IdentifierGenerator::class,
                ],
                'factories' => [
                    Store\DbalStore::class => Store\DbalStoreFactory::class,

                    // @phpstan-ignore-next-line classConstant.deprecatedClass
                    Publisher\FiberSubscriptionsPublisher::class => Publisher\AbstractSubscriptionsPublisherFactory::class,
                    Publisher\MiddlewarePublisher::class => Publisher\MiddlewarePublisherFactory::class,

                    Handler\DbalTransactionalMiddlewareHandler::class => Handler\DbalTransactionalMiddlewareHandlerFactory::class,
                    Handler\FiberDelegateMiddlewareHandler::class => Handler\FiberDelegateMiddlewareHandlerFactory::class,
                ],
            ],
            MiddlewarePublisher::class => [
                'handlers' => $this->getHandlers(),
            ],
        ];
    }

    /**
     * @return array<array{class: class-string<Handler\MiddlewareHandler>, prio: int}>
     */
    private function getHandlers(): array
    {
        $handlers = [['class' => Handler\FiberDelegateMiddlewareHandler::class, 'prio' => 0]];

        if ($this->enableDbalTransaction) {
            $handlers[] = ['class' => Handler\DbalTransactionalMiddlewareHandler::class, 'prio' => 9];
        }

        return $handlers;
    }
}
