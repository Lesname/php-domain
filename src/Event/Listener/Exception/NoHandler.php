<?php

declare(strict_types=1);

namespace LesDomain\Event\Listener\Exception;

use LesDomain\Event\Event;
use LesDomain\Exception\AbstractException;

/**
 * @psalm-immutable
 *
 * @deprecated
 */
final class NoHandler extends AbstractException
{
    public function __construct(public readonly Event $event)
    {
        parent::__construct(
            sprintf(
                'No handler for event "%s"',
                $event::class,
            ),
        );
    }
}
