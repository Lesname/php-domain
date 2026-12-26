<?php

declare(strict_types=1);

namespace LesDomain\Exception;

use Exception;

/**
 * @psalm-immutable
 *
 * @psalm-suppress MutableDependency base dependency
 *
 * @deprecated
 */
abstract class AbstractException extends Exception
{
}
