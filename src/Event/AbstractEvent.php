<?php

declare(strict_types=1);

namespace LesDomain\Event;

use Override;
use LesDomain\Event\Property\Target;
use LesDomain\Event\Property\Action;
use LesDomain\Event\Property\Headers;
use LesValueObject\Number\Int\Date\MilliTimestamp;

/**
 * @psalm-immutable
 *
 * @deprecated
 */
abstract class AbstractEvent implements Event
{
    // phpcs:disable
    #[Override]
    public Target $target {
        get => Target::fromClassname($this::class);
    }

    #[Override]
    public Action $action {
        get => Action::fromClassname($this::class);
    }
    // phpcs:enable

    public function __construct(
        #[Override]
        public readonly MilliTimestamp $occurredOn,
        #[Override]
        public readonly Headers $headers,
    ) {}

    /**
     * @return array<mixed>
     */
    #[Override]
    public function getParameters(): array
    {
        $parameters = get_object_vars($this);
        unset(
            $parameters['occurredOn'],
            $parameters['headers'],
            $parameters['action'],
            $parameters['target'],
        );

        return $parameters;
    }

    /**
     * @return array<string, mixed>
     */
    #[Override]
    public function jsonSerialize(): array
    {
        return [
            'target' => $this->target,
            'action' => $this->action,
            'parameters' => $this->getParameters(),
            'occurredOn' => $this->occurredOn,
            'headers' => $this->headers,
        ];
    }
}
