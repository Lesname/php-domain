<?php

declare(strict_types=1);

namespace LesDomain\Event\Publisher\Middleware\Handler;

use Doctrine\DBAL\Connection;
use Psr\Container\ContainerInterface;

/**
 * @deprecated
 */
final class DbalTransactionalMiddlewareHandlerFactory
{
    public function __invoke(ContainerInterface $container): DbalTransactionalMiddlewareHandler
    {
        $db = $container->get(Connection::class);
        assert($db instanceof Connection);

        return new DbalTransactionalMiddlewareHandler($db);
    }
}
