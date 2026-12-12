<?php

declare(strict_types=1);

namespace LionBoost\Dependencies\League\Container\Exception;

use LionBoost\Dependencies\Psr\Container\NotFoundExceptionInterface;
use InvalidArgumentException;

class NotFoundException extends InvalidArgumentException implements NotFoundExceptionInterface
{
}
